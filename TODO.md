# Category Filter Fix - TODO

## Steps to Complete:

- [x] 1. Create `database/add_category_column.sql` and execute schema update + data migration
- [x] 2. Update `full_seed_products.sql` to include `category` column (optional, for future seeds)
- [x] 3. Edit `products/index.php` - add category mapping, update SQL query to use `category = ?`
- [x] 4. Edit `admin/products.php` - add category select dropdown to form, update INSERT query
- [x] 5. Test all categories (visit products/index.php?category=bag etc.) – fixed bags to show all
- [ ] 6. Verify no errors, complete task

Current progress: Step 1 complete. DB updated (bags:5, wallets:10, shoes:10, gowns:10, watches:10, other:5)
