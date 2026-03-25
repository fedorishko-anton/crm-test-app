
## 1. Опис потоку подій

1. Create order, POST request to http://localhost:8000/api/order
2. Model observer, dispatch OrderCreated event
3. OrderCreated event listener [ReserveStockListener.php](app/Listeners/ReserveStockListener.php) handles InventoryService 
4. InventoryService does the main business logic
5. If stock is not enough, CheckSupplierStatusJob is dispatched
## 2. Cтратегія обробки помилок
1. timeout + retry
2. State machine, for correct order status transitions

## 3. Що б ви покращили у продакшн-версії
1. Refactoring things like $response['status'] to DTO
2. Add notifications on order status changes and errors


# Test data

* composer install
* mkdir -p bootstrap/cache
* php artisan migrate --seed (test inventory inside seeder)
* npm install (node v22>)
* composer run dev

### Endpoints
Create order POST http://localhost:8000/api/order
Body:
`{
  "sku": "ABC123",
  "qty": 10
}`
