# Quick Test Guide - Product Management

## Login Credentials

**Admin Account** (Full Access)
- Email: `admin@example.com`
- Password: `password`
- Role: Admin

**Regular User Account** (Limited Access)
- Email: `test@example.com`
- Password: `password`
- Role: User

## Pre-seeded Data

### Categories
- Electronics
- Clothing
- Books

### Users
- 1 Admin User
- 1 Regular User

## Testing Steps

### 1. Create a Product

1. Login as admin
2. Go to Dashboard → Products
3. Click "+ Add Product" button
4. Fill in form:
   - **Category**: Select from dropdown (e.g., Electronics)
   - **SKU**: Enter product SKU (optional)
   - **Product Name**: Type "iPhone 15 Pro"
   - **Slug**: Should auto-fill as "iphone-15-pro"
   - **Short Description**: Enter brief description
   - **Full Description**: Enter detailed description
   - **Price**: Enter 99999
   - **Sale Price**: Enter 79999 (optional)
   - **Stock**: Enter 50
   - **Status**: Select "Active"
   - **Images**: Upload product images (optional)
5. Click "Save Product" button
6. Verify success toast appears
7. Check that you're redirected to products list
8. Verify product appears in table

### 2. Edit a Product

1. In products list, click "Edit" button on any product
2. Modify fields:
   - Change product name (slug should update)
   - Change price/sale price
   - Change stock quantity
   - Change status
   - Upload new images
3. View existing images with thumbnails
4. Click delete on any existing image to remove it
5. Click "Update Product" button
6. Verify success toast appears
7. Confirm changes in products list

### 3. Delete a Product

1. In products list, find a product
2. Click "Delete" button
3. Confirm deletion in popup
4. Verify product removed from list
5. Check success message

### 4. Test Validation

1. Try creating product without:
   - Product name → Should show error
   - Category → Should show error
   - Price → Should show error
2. Try entering invalid price (text) → Should show error
3. Try empty form submission → Should show all errors

### 5. Test Slug Auto-Generation

1. Create new product
2. Type "MacBook Pro 16 inch M4"
3. Verify slug becomes "macbook-pro-16-inch-m4"
4. Type "Samsung 4K TV (85 inch)"
5. Verify slug becomes "samsung-4k-tv-85-inch"
6. Test with special characters: "Sony α7R V"
7. Verify slug becomes "sony-7r-v" (special chars removed)

### 6. Test Image Management

1. Create product with multiple images
2. Edit product, verify images show in grid
3. View image thumbnails
4. Click delete on image → Should delete file and record
5. Verify deleted images no longer appear
6. Upload new images during edit

## Expected Behaviors

✅ Slug auto-generates when typing product name
✅ Slug field can be manually edited/overridden
✅ All validation errors display in one alert box
✅ Success toast appears in top-right corner after operations
✅ Images upload and display correctly
✅ Images can be individually deleted
✅ Product data persists across page reloads
✅ Form pre-populates on edit page
✅ Redirects work correctly after each operation
✅ Categories are selectable from dropdown
✅ Price and sale price can be decimal values
✅ Stock quantity is tracked

## Database Tables

### Users
- id, name, email, password, role (admin/user), created_at, updated_at

### Categories
- id, name, slug, description, status, created_at, updated_at

### Products
- id, category_id, sku, name, slug, short_description, description
- price, sale_price, stock, is_stock_tracked, status, created_at, updated_at

### Product Images
- id, product_id, file_path, is_main, position, created_at, updated_at

## Troubleshooting

**If getting "Route not defined" error:**
- Run: `php artisan route:list | findstr products`
- All routes should show `admin.products.*`

**If database errors occur:**
- Run: `php artisan migrate:fresh --seed`
- This resets database and creates test data

**If images not uploading:**
- Check `public/uploads/products/` directory exists
- Verify directory has write permissions
- Check Laravel logs: `storage/logs/laravel.log`

**If validation errors not showing:**
- Clear cache: `php artisan cache:clear`
- Clear view: `php artisan view:clear`

## Quick Commands

```bash
# Start development server
php artisan serve

# Refresh database with test data
php artisan migrate:fresh --seed

# Clear all caches
php artisan cache:clear

# View all routes
php artisan route:list

# Tinker shell (interactive PHP)
php artisan tinker
```
