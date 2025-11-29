# 🧪 RBAC Testing Quick Checklist

## ⚡ Quick Test (5 minutes)

### Test 1: Create Users
```bash
php artisan tinker
User::create(['name'=>'User','email'=>'user@test.com','password'=>bcrypt('pass'),'role'=>'user']);
User::create(['name'=>'Admin','email'=>'admin@test.com','password'=>bcrypt('pass'),'role'=>'admin']);
exit
```

### Test 2: Start Server
```bash
php artisan serve
```

### Test 3: Run Tests

**Test 3.1: User Access**
- [ ] Go to http://localhost:8000
- [ ] Login as user@test.com / pass
- [ ] See home page ✅
- [ ] Go to /dashboard
- [ ] Redirected to home ✅

**Test 3.2: Admin Access**
- [ ] Logout
- [ ] Login as admin@test.com / pass
- [ ] See dashboard ✅
- [ ] Go to /
- [ ] Redirected to dashboard ✅

**Test 3.3: Back Button**
- [ ] Logout
- [ ] Click browser back button
- [ ] See login page (not cached) ✅

---

## ✅ Results Expected

| Test | User | Admin | Anonymous |
|------|------|-------|-----------|
| Access / | ✅ | ❌ → /dashboard | ❌ → /login |
| Access /dashboard | ❌ → / | ✅ | ❌ → /login |
| Access /profile | ✅ | ✅ | ❌ → /login |
| Login page while logged in | ❌ → / | ❌ → /dashboard | ✅ |
| Back button after logout | Shows login, not cached | Shows login, not cached | N/A |

---

## 🎯 All Tests Passing?

**YES** → You're done! 🎉
**NO** → Check troubleshooting in RBAC_QUICK_REFERENCE.md

---

## 📝 Common Issues

| Issue | Fix |
|-------|-----|
| Routes not responding | `php artisan optimize:clear` |
| Role not set | Check fillable in User.php |
| Back button shows page | Clear browser cache |
| Can't login | Create user in tinker |
| Middleware errors | Check middleware files exist |

---

Done! ✅
