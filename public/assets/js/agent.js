(function () {
    const WEBHOOK_URL =
        "https://ehatesham.app.n8n.cloud/webhook/2d05c3e2-1556-4e61-a243-997af32452ff/chat";

    // ---------- Styles (same as before, trimmed) ----------
    const css = `
  .cb-chat-launcher{position:fixed;right:20px;bottom:20px;z-index:99999;width:56px;height:56px;border-radius:50%;
    background:#111827;color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 20px rgba(0,0,0,.2);cursor:pointer;font-weight:700;font-size:18px}
  .cb-chat-window{position:fixed;right:20px;bottom:90px;z-index:99999;width:360px;max-height:75vh;background:#fff;border-radius:14px;
    box-shadow:0 20px 40px rgba(0,0,0,.16);display:none;overflow:hidden;border:1px solid #e5e7eb}
  .cb-chat-header{background:#111827;color:#fff;padding:12px 14px;font-weight:600;display:flex;justify-content:space-between;align-items:center}
  .cb-chat-body{padding:12px;height:420px;overflow:auto;background:#f9fafb}
  .cb-msg{margin:8px 0;display:flex}
  .cb-msg-user{justify-content:flex-end}
  .cb-bubble{max-width:78%;padding:10px 12px;border-radius:12px;line-height:1.35;font-size:14px;white-space:pre-wrap;word-wrap:break-word}
  .cb-bubble-user{background:#111827;color:#fff;border-bottom-right-radius:4px}
  .cb-bubble-bot{background:#fff;color:#111827;border:1px solid #e5e7eb;border-bottom-left-radius:4px}
  .cb-chat-input{display:flex;gap:8px;padding:10px;border-top:1px solid #e5e7eb;background:#fff}
  .cb-chat-input input{flex:1;border:1px solid #e5e7eb;border-radius:10px;padding:10px 12px;font-size:14px}
  .cb-chat-input button{border:none;background:#111827;color:#fff;padding:10px 14px;border-radius:10px;cursor:pointer;font-weight:600}
  .cb-typing{font-size:12px;color:#6b7280;margin-top:4px}
  `;
    const style = document.createElement("style");
    style.innerHTML = css;
    document.head.appendChild(style);

    // ---------- DOM ----------
    const launcher = document.createElement("button");
    launcher.className = "cb-chat-launcher";
    launcher.innerHTML = "💬";
    const win = document.createElement("div");
    win.className = "cb-chat-window";
    win.innerHTML = `
    <div class="cb-chat-header">
      <div>Chat</div>
      <button id="cb-close" style="background:transparent;border:none;color:#fff;font-size:18px;cursor:pointer;">×</button>
    </div>
    <div id="cb-body" class="cb-chat-body"></div>
    <div class="cb-chat-input">
      <input id="cb-input" type="text" placeholder="Type your message..." />
      <button id="cb-send">Send</button>
    </div>`;
    document.body.appendChild(launcher);
    document.body.appendChild(win);

    const bodyEl = win.querySelector("#cb-body");
    const inputEl = win.querySelector("#cb-input");
    const sendBtn = win.querySelector("#cb-send");
    const closeBtn = win.querySelector("#cb-close");

    // ---------- Session handling ----------
    const localKey = "cb_server_session_id";
    let serverSessionId = localStorage.getItem(localKey) || null;

    function addMsg(role, text) {
        const wrap = document.createElement("div");
        wrap.className =
            "cb-msg " + (role === "user" ? "cb-msg-user" : "cb-msg-bot");
        const b = document.createElement("div");
        b.className =
            "cb-bubble " +
            (role === "user" ? "cb-bubble-user" : "cb-bubble-bot");
        b.textContent = text;
        wrap.appendChild(b);
        bodyEl.appendChild(wrap);
        bodyEl.scrollTop = bodyEl.scrollHeight;
    }
    let typingEl = null;
    function showTyping() {
        if (typingEl) return;
        typingEl = document.createElement("div");
        typingEl.className = "cb-typing";
        typingEl.textContent = "Typing…";
        bodyEl.appendChild(typingEl);
        bodyEl.scrollTop = bodyEl.scrollHeight;
    }
    function hideTyping() {
        if (!typingEl) return;
        typingEl.remove();
        typingEl = null;
    }

    // ---------- EXACT PAYLOAD your n8n expects ----------
    async function sendPayload(payloadObj) {
        const res = await fetch(WEBHOOK_URL, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payloadObj),
        });
        const ct = res.headers.get("content-type") || "";
        return ct.includes("application/json") ? res.json() : res.text();
    }

    // Optional INIT: if your workflow supports creating/returning a server sessionId
    async function ensureServerSession() {
        if (serverSessionId) return serverSessionId;
        try {
            // If your n8n supports init:
            // Expecting response like { sessionId: "<uuid>", message: "Welcome ..." }
            const initResp = await sendPayload({ action: "init" });
            if (initResp && initResp.sessionId) {
                serverSessionId = initResp.sessionId;
                localStorage.setItem(localKey, serverSessionId);
                if (initResp.message) addMsg("bot", initResp.message);
            } else {
                // Fallback: make a pseudo id (if server doesn't issue)
                serverSessionId =
                    "cb_" + Math.random().toString(36).slice(2) + Date.now();
                localStorage.setItem(localKey, serverSessionId);
            }
        } catch (e) {
            // Fallback if init fails
            serverSessionId =
                "cb_" + Math.random().toString(36).slice(2) + Date.now();
            localStorage.setItem(localKey, serverSessionId);
        }
        return serverSessionId;
    }

    async function sendUserText(text) {
        addMsg("user", text);
        showTyping();
        try {
            await ensureServerSession();
            const payload = {
                action: "sendMessage",
                sessionId: serverSessionId,
                chatInput: text,
            };
            const resp = await sendPayload(payload);
            hideTyping();

            if (typeof resp === "string") {
                // plain text
                addMsg("bot", resp);
            } else if (resp) {
                // ✅ now also handles { "output": "Abhi 40 apples hain." }
                const botText =
                    resp.output || // <— add this line
                    resp.reply ||
                    resp.message ||
                    resp.text ||
                    JSON.stringify(resp, null, 2);

                addMsg("bot", botText);

                if (resp.sessionId && resp.sessionId !== serverSessionId) {
                    serverSessionId = resp.sessionId;
                    localStorage.setItem(localKey, serverSessionId);
                }
            } else {
                addMsg("bot", "✅ Received.");
            }
        } catch (e) {
            hideTyping();
            addMsg("bot", "❌ Network/Server error.");
            console.error(e);
        }
    }

    // ---------- Events ----------
    launcher.onclick = () => {
        win.style.display =
            win.style.display === "none" || !win.style.display
                ? "block"
                : "none";
    };
    closeBtn.onclick = () => {
        win.style.display = "none";
    };
    sendBtn.onclick = () => {
        const t = (inputEl.value || "").trim();
        if (!t) return;
        inputEl.value = "";
        sendUserText(t);
    };
    inputEl.addEventListener("keydown", (e) => {
        if (e.key === "Enter" && !e.shiftKey) {
            e.preventDefault();
            const t = (inputEl.value || "").trim();
            if (!t) return;
            inputEl.value = "";
            sendUserText(t);
        }
    });

    // ---------- Welcome ----------
    addMsg("bot", "Namaste! Type your query. 😊");
})();
