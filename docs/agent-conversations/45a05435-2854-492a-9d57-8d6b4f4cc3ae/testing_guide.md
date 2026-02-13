# ElDaleel Manual Testing Guide

## Admin Credentials

**Email**: `admin@eldalil.com`  
**Password**: `password`

---

## Admin Panel Testing

### Access Admin Panel

1. Navigate to: http://eldaleel.test/login
2. Login with credentials above
3. You should be redirected to: http://eldaleel.test/admin

---

## Module Testing Checklist

### 1. Geography Module Testing

#### Provinces (`/admin/geography/provinces`)

**Test Create:**
- [ ] Click "Create" or "Add Province" button
- [ ] Fill in English name: "Test Province EN"
- [ ] Fill in Arabic name: "محافظة تجريبية"
- [ ] Click Save
- [ ] Verify success message appears
- [ ] Verify new province appears in list

**Test Edit:**
- [ ] Click Edit on any province
- [ ] Modify English name
- [ ] Click Save
- [ ] Verify changes are saved

**Test Delete:**
- [ ] Click Delete on a test province
- [ ] Confirm deletion
- [ ] Verify province is removed from list

**Test Search:**
- [ ] Enter search term in search box
- [ ] Verify results are filtered

#### Areas (`/admin/geography/areas`)
- [ ] Repeat CRUD tests similar to Provinces
- [ ] Verify province dropdown works
- [ ] Test cascading relationship

#### Centers (`/admin/geography/centers`)
- [ ] Repeat CRUD tests
- [ ] Verify area dropdown works

#### Streets (`/admin/geography/streets`)
- [ ] Repeat CRUD tests
- [ ] Verify center dropdown works

---

### 2. Catalog Module Testing

#### Categories (`/admin/catalog/categories`)

**Test Create:**
- [ ] Click "Create Category"
- [ ] Fill in English name: "Test Category"
- [ ] Fill in Arabic name: "فئة تجريبية"
- [ ] Click Save
- [ ] Verify slug is auto-generated
- [ ] Verify success message

**Test Edit:**
- [ ] Edit existing category
- [ ] Verify slug updates if name changes

**Test Delete:**
- [ ] Delete test category
- [ ] Verify subcategories are handled (cascade or prevent)

**Test Pagination:**
- [ ] Navigate through pages if more than 10 categories

#### SubCategories (`/admin/catalog/sub-categories`)
- [ ] Test CRUD operations
- [ ] Verify category dropdown
- [ ] Test slug generation

#### Merchants (`/admin/catalog/merchants`)
- [ ] Test CRUD operations
- [ ] Verify all dropdowns (Street, SubCategory, User)
- [ ] Test image upload (if applicable)

#### Products (if route exists)
- [ ] Test CRUD operations
- [ ] Verify merchant dropdown
- [ ] Test product type enum (product/service)
- [ ] Test price validation

---

### 3. Sales Module Testing

#### Orders (`/admin/sales/orders`)

**Test List View:**
- [ ] Verify orders display with user and merchant info
- [ ] Test search by order ID or user name
- [ ] Test status filter dropdown
- [ ] Verify pagination

**Test Order Details:**
- [ ] Click on an order to view details
- [ ] Verify order items are displayed
- [ ] Verify transaction information
- [ ] Check status badges

**Status Updates (if editable):**
- [ ] Test changing order status
- [ ] Test payment status updates

---

### 4. Recruitment Module Testing

#### Jobs (`/admin/recruitment/jobs`)

**Test List View:**
- [ ] Verify jobs display with merchant info
- [ ] Test search by job title or merchant name
- [ ] Verify application count displays
- [ ] Test pagination

**Test Job Details:**
- [ ] Click on a job to view details
- [ ] Verify all job information displays
- [ ] Check applications list (if accessible)

---

## API Endpoint Testing

### Setup

**Tool**: Use Postman, Insomnia, or curl

**Base URL**: `http://eldaleel.test/api/v1`

**Authentication** (when implemented):
```bash
# Get token
curl -X POST http://eldaleel.test/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@eldalil.com","password":"password"}'

# Use token in requests
curl -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  http://eldaleel.test/api/v1/provinces
```

---

### Geography API Tests

#### Provinces

**GET /api/v1/provinces** - List all provinces
```bash
curl http://eldaleel.test/api/v1/provinces
```
Expected: JSON array of provinces with DTO structure

**GET /api/v1/provinces/{id}** - Get single province
```bash
curl http://eldaleel.test/api/v1/provinces/1
```
Expected: Single province JSON object

**POST /api/v1/provinces** - Create province
```bash
curl -X POST http://eldaleel.test/api/v1/provinces \
  -H "Content-Type: application/json" \
  -d '{
    "name_en": "API Test Province",
    "name_ar": "محافظة API"
  }'
```
Expected: 201 Created with province data

**PUT /api/v1/provinces/{id}** - Update province
```bash
curl -X PUT http://eldaleel.test/api/v1/provinces/1 \
  -H "Content-Type: application/json" \
  -d '{
    "name_en": "Updated Province",
    "name_ar": "محافظة محدثة"
  }'
```
Expected: 200 OK with updated data

**DELETE /api/v1/provinces/{id}** - Delete province
```bash
curl -X DELETE http://eldaleel.test/api/v1/provinces/1
```
Expected: 204 No Content or 200 OK

---

### Catalog API Tests

#### Categories

**GET /api/v1/categories**
```bash
curl http://eldaleel.test/api/v1/categories
```
- [ ] Verify CategoryResource structure
- [ ] Check sub_categories_count field
- [ ] Verify slug is present

**POST /api/v1/categories**
```bash
curl -X POST http://eldaleel.test/api/v1/categories \
  -H "Content-Type: application/json" \
  -d '{
    "name_en": "API Category",
    "name_ar": "فئة API"
  }'
```
- [ ] Verify slug auto-generation
- [ ] Check validation errors for missing fields

#### Products

**POST /api/v1/products**
```bash
curl -X POST http://eldaleel.test/api/v1/products \
  -H "Content-Type: application/json" \
  -d '{
    "merchant_id": 1,
    "name": "Test Product",
    "description": "Test Description",
    "price": 99.99,
    "type": "product"
  }'
```
- [ ] Test enum validation (type: product/service)
- [ ] Test price validation (numeric, min:0)

---

### Sales API Tests

#### Orders

**GET /api/v1/orders**
```bash
curl http://eldaleel.test/api/v1/orders
```
- [ ] Verify OrderResource structure
- [ ] Check order_items relationship
- [ ] Verify status enum values

**POST /api/v1/orders**
```bash
curl -X POST http://eldaleel.test/api/v1/orders \
  -H "Content-Type: application/json" \
  -d '{
    "user_id": 1,
    "merchant_id": 1,
    "total_amount": 150.00,
    "status": "pending",
    "payment_status": "pending"
  }'
```
- [ ] Test status enum validation
- [ ] Test payment_status enum validation

#### Order Items

**POST /api/v1/order-items**
```bash
curl -X POST http://eldaleel.test/api/v1/order-items \
  -H "Content-Type: application/json" \
  -d '{
    "order_id": 1,
    "product_id": 1,
    "quantity": 2,
    "price": 50.00,
    "attributes": {"size": "large", "color": "blue"}
  }'
```
- [ ] Test JSON attributes field
- [ ] Verify json_valid constraint

---

### Recruitment API Tests

#### Jobs

**GET /api/v1/jobs**
```bash
curl http://eldaleel.test/api/v1/jobs
```
- [ ] Verify JobResource structure
- [ ] Check merchant relationship

**POST /api/v1/jobs**
```bash
curl -X POST http://eldaleel.test/api/v1/jobs \
  -H "Content-Type: application/json" \
  -d '{
    "merchant_id": 1,
    "title": "Software Developer",
    "description": "Looking for experienced developer",
    "requirements": "5+ years experience"
  }'
```

#### Job Applications

**POST /api/v1/job-applications**
```bash
curl -X POST http://eldaleel.test/api/v1/job-applications \
  -H "Content-Type: application/json" \
  -d '{
    "job_id": 1,
    "user_id": 2,
    "cv_path": "/uploads/cv.pdf",
    "status": "pending"
  }'
```
- [ ] Test status enum validation (pending/accepted/rejected)

---

## DTO Verification Checklist

### API Controllers ✅
- [x] All controllers accept Input DTOs
- [x] All controllers return Output DTOs (Resources)
- [x] Validation handled by DTOs

### Services ✅
- [x] All services accept Input DTOs
- [x] All services return Models
- [x] Business logic centralized

### Livewire Components ❌ **NEEDS UPDATE**
- [ ] CategoryIndex - NOT using DTOs (uses arrays directly)
- [ ] SubCategoryIndex - NOT using DTOs
- [ ] MerchantIndex - NOT using DTOs
- [ ] OrderIndex - Read-only (OK for now)
- [ ] JobIndex - Read-only (OK for now)
- [ ] ProvinceIndex - ✅ Already updated

**Required Updates:**
1. Update CategoryIndex to use CreateCategoryData/UpdateCategoryData
2. Update SubCategoryIndex to use DTOs
3. Update MerchantIndex to use DTOs
4. Update ProductIndex (if exists) to use DTOs

---

## Validation Testing

### Test Invalid Data

**Missing Required Fields:**
```bash
curl -X POST http://eldaleel.test/api/v1/categories \
  -H "Content-Type: application/json" \
  -d '{}'
```
Expected: 422 Unprocessable Entity with validation errors

**Invalid Enum Values:**
```bash
curl -X POST http://eldaleel.test/api/v1/orders \
  -H "Content-Type: application/json" \
  -d '{
    "user_id": 1,
    "merchant_id": 1,
    "total_amount": 100,
    "status": "invalid_status"
  }'
```
Expected: 422 with enum validation error

**Invalid Foreign Keys:**
```bash
curl -X POST http://eldaleel.test/api/v1/products \
  -H "Content-Type: application/json" \
  -d '{
    "merchant_id": 99999,
    "name": "Test",
    "price": 10
  }'
```
Expected: 422 with "merchant_id does not exist" error

---

## Performance Testing

- [ ] Test pagination with large datasets
- [ ] Verify N+1 query prevention (use `withCount`, `with`)
- [ ] Check response times for list endpoints
- [ ] Test concurrent requests

---

## Browser Console Testing

1. Open browser DevTools (F12)
2. Navigate through admin pages
3. Check Console tab for:
   - [ ] No JavaScript errors
   - [ ] No 404 errors for assets
   - [ ] No CORS errors (for API calls)

---

## Next Steps After Testing

1. **Fix Livewire Components**: Update to use DTOs
2. **Add Sanctum Authentication**: Protect API routes
3. **Write Automated Tests**: Feature tests for all endpoints
4. **API Documentation**: Generate with Laravel Scribe
5. **Error Handling**: Standardize API error responses

---

## Common Issues & Solutions

### Issue: Login redirects to home instead of admin
**Solution**: Check middleware and route guards

### Issue: API returns 404
**Solution**: Verify API routing is enabled in `bootstrap/app.php`

### Issue: Validation errors not showing
**Solution**: Check DTO `rules()` method implementation

### Issue: Foreign key constraint errors
**Solution**: Ensure related records exist before creating

---

**Testing Date**: ___________  
**Tested By**: ___________  
**Issues Found**: ___________
