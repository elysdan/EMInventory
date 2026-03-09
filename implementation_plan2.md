# Subcategories CRUD + Enhanced Categories Index

## Proposed Changes

### Database

#### [NEW] Migration: `create_sub_categories_table`
- [id](file:///C:/Users/elysdan/.gemini/antigravity/scratch/inventario_tech/app/Http/Controllers/DepartmentController.php#12-21), `category_id` (FK), [name](file:///C:/Users/elysdan/.gemini/antigravity/scratch/inventario_tech/app/Http/Controllers/DepartmentExportController.php#11-20), `timestamps`

#### [NEW] Migration: `add_sub_category_id_to_equipment`
- Add nullable `sub_category_id` FK to [equipment](file:///C:/Users/elysdan/.gemini/antigravity/scratch/inventario_tech/app/Models/Employee.php#16-20) table

---

### Models

#### [MODIFY] [Category.php](file:///C:/Users/elysdan/.gemini/antigravity/scratch/inventario_tech/app/Models/Category.php)
- Add `subCategories()` hasMany relationship

#### [NEW] SubCategory.php
- `belongsTo(Category)`, `hasMany(Equipment)`
- `$fillable = ['name', 'category_id']`

#### [MODIFY] [Equipment.php](file:///C:/Users/elysdan/.gemini/antigravity/scratch/inventario_tech/app/Models/Equipment.php)
- Add nullable `sub_category_id` to fillable
- Add `subCategory()` belongsTo relationship

---

### Controllers

#### [MODIFY] [CategoryController.php](file:///C:/Users/elysdan/.gemini/antigravity/scratch/inventario_tech/app/Http/Controllers/CategoryController.php)
- [index()](file:///C:/Users/elysdan/.gemini/antigravity/scratch/inventario_tech/app/Http/Controllers/CategoryController.php#21-29): Load categories with counts (assigned/unassigned equipment)
- [show()](file:///C:/Users/elysdan/.gemini/antigravity/scratch/inventario_tech/app/Http/Controllers/DepartmentController.php#44-48): Display category detail with its subcategories list

#### [NEW] SubCategoryController.php
- Full CRUD nested under category: `categories/{category}/sub-categories`
- [index](file:///C:/Users/elysdan/.gemini/antigravity/scratch/inventario_tech/app/Http/Controllers/CategoryController.php#21-29) → list subcategories for a category
- `create/store` → add subcategory
- `edit/update` → modify subcategory
- [destroy](file:///C:/Users/elysdan/.gemini/antigravity/scratch/inventario_tech/app/Http/Controllers/DepartmentController.php#65-71) → delete subcategory

---

### Views

#### [MODIFY] [categories/index.blade.php](file:///C:/Users/elysdan/.gemini/antigravity/scratch/inventario_tech/resources/views/categories/index.blade.php)
Add 4 new columns:
| Sub-categorías | Asignados | Disponibles | Estado |
|---|---|---|---|
| Count badge | # assigned | # unassigned | 🔴 Crítico (≤10) / 🟢 Suficiente (>10) |

Add "Detalles" button → goes to `categories.show`

#### [NEW] categories/show.blade.php
- Shows category name + subcategories table with CRUD actions
- "Registrar Sub-categoría" button

#### [NEW] sub-categories/form.blade.php
- Name input field for create/edit subcategory

---

### Routes

#### [MODIFY] [web.php](file:///C:/Users/elysdan/.gemini/antigravity/scratch/inventario_tech/routes/web.php)
- Add nested resource: `Route::resource('categories.sub-categories', SubCategoryController::class)`

## Stock Status Logic
- **Disponibles** = equipment WHERE `category_id = X` AND `employee_id IS NULL`
- **Crítico**: disponibles ≤ 10
- **Suficiente**: disponibles > 10
