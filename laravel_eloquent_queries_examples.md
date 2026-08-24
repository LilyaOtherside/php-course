# Приклади Eloquent-запитів у Laravel: від простих до великих

Нижче приклади Eloquent-запитів у Laravel — від найпростіших до більш “великих” / production-like.

Умовно будемо мати моделі:

```php
User
Post
Comment
Order
OrderItem
Product
Category
```

---

## 1. Найпростіші запити

### Отримати всі записи

```php
$users = User::all();
```

### Знайти по `id`

```php
$user = User::find(1);
```

### Знайти або кинути 404

```php
$user = User::findOrFail($id);
```

### Отримати перший запис

```php
$user = User::first();
```

### Отримати перший запис за умовою

```php
$user = User::where('email', 'test@example.com')->first();
```

---

## 2. Прості `where`

### Один фільтр

```php
$activeUsers = User::where('is_active', true)->get();
```

### Декілька фільтрів

```php
$users = User::where('is_active', true)
    ->where('role', 'admin')
    ->get();
```

### `orWhere`

```php
$users = User::where('role', 'admin')
    ->orWhere('role', 'manager')
    ->get();
```

### `whereIn`

```php
$users = User::whereIn('role', ['admin', 'manager', 'editor'])->get();
```

### `whereBetween`

```php
$orders = Order::whereBetween('total_price', [100, 500])->get();
```

### `whereDate`

```php
$orders = Order::whereDate('created_at', today())->get();
```

---

## 3. Сортування, ліміти, пагінація

### Сортування

```php
$users = User::orderBy('created_at', 'desc')->get();
```

Або коротше:

```php
$users = User::latest()->get();
```

### Ліміт

```php
$users = User::latest()
    ->limit(10)
    ->get();
```

### Пагінація

```php
$users = User::where('is_active', true)
    ->latest()
    ->paginate(15);
```

### Cursor pagination для великих таблиць

```php
$users = User::where('is_active', true)
    ->orderBy('id')
    ->cursorPaginate(50);
```

---

## 4. Вибір конкретних колонок

```php
$users = User::select('id', 'name', 'email')->get();
```

Для API це часто краще, ніж тягнути всі поля.

```php
$users = User::select(['id', 'name', 'avatar'])
    ->where('is_active', true)
    ->get();
```

---

## 5. Створення, оновлення, видалення

### Створити запис

```php
$user = User::create([
    'name' => 'Denys',
    'email' => 'denys@example.com',
    'password' => bcrypt('password'),
]);
```

### Оновити один запис

```php
$user = User::findOrFail($id);

$user->update([
    'name' => 'New Name',
]);
```

### Масове оновлення

```php
User::where('is_active', false)
    ->update([
        'status' => 'inactive',
    ]);
```

### Видалити

```php
$user = User::findOrFail($id);

$user->delete();
```

### Видалити по умові

```php
User::where('is_active', false)
    ->delete();
```

---

## 6. Зв’язки: `hasMany`, `belongsTo`

Наприклад:

```php
class User extends Model
{
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
```

```php
class Post extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
```

### Отримати пости користувача

```php
$user = User::findOrFail($id);

$posts = $user->posts;
```

### Краще — як query builder

```php
$posts = $user->posts()
    ->where('is_published', true)
    ->latest()
    ->get();
```

### Отримати автора поста

```php
$post = Post::findOrFail($id);

$author = $post->user;
```

---

## 7. Eager loading: `with`

Щоб уникнути проблеми N+1:

```php
$posts = Post::with('user')->latest()->get();
```

Тепер можна без додаткових запитів:

```php
foreach ($posts as $post) {
    echo $post->user->name;
}
```

### Кілька зв’язків

```php
$posts = Post::with(['user', 'comments'])->latest()->get();
```

### Вкладені зв’язки

```php
$posts = Post::with([
    'user',
    'comments.user',
])->latest()->get();
```

---

## 8. Фільтрація по зв’язках: `whereHas`

### Пости, у яких є коментарі

```php
$posts = Post::whereHas('comments')->get();
```

### Пости, у яких є схвалені коментарі

```php
$posts = Post::whereHas('comments', function ($query) {
    $query->where('is_approved', true);
})->get();
```

### Користувачі, які мають хоча б одне замовлення

```php
$users = User::whereHas('orders')->get();
```

### Користувачі із замовленнями на суму більше 1000

```php
$users = User::whereHas('orders', function ($query) {
    $query->where('total_price', '>', 1000);
})->get();
```

---

## 9. `withCount`, `withSum`, `withAvg`

### Кількість постів у кожного користувача

```php
$users = User::withCount('posts')->get();
```

В результаті буде поле:

```php
$user->posts_count;
```

### Кількість тільки опублікованих постів

```php
$users = User::withCount([
    'posts as published_posts_count' => function ($query) {
        $query->where('is_published', true);
    },
])->get();
```

### Сума замовлень користувача

```php
$users = User::withSum('orders', 'total_price')->get();
```

Потім:

```php
$user->orders_sum_total_price;
```

---

## 10. Складніші умови з групуванням

### Правильне групування `orWhere`

```php
$users = User::where('is_active', true)
    ->where(function ($query) {
        $query->where('role', 'admin')
            ->orWhere('role', 'manager');
    })
    ->get();
```

SQL-логіка буде така:

```sql
is_active = true AND (role = 'admin' OR role = 'manager')
```

---

## 11. Пошук

### Простий пошук по назві

```php
$posts = Post::where('title', 'like', "%{$search}%")->get();
```

### Пошук по кількох полях

```php
$posts = Post::where(function ($query) use ($search) {
    $query->where('title', 'like', "%{$search}%")
        ->orWhere('content', 'like', "%{$search}%");
})->get();
```

### Пошук користувачів по імені або email

```php
$users = User::where(function ($query) use ($search) {
    $query->where('name', 'like', "%{$search}%")
        ->orWhere('email', 'like', "%{$search}%");
})->paginate(20);
```

---

## 12. Умовні запити через `when`

Дуже зручно для фільтрів у контролері.

```php
$users = User::query()
    ->when($request->filled('role'), function ($query) use ($request) {
        $query->where('role', $request->role);
    })
    ->when($request->filled('is_active'), function ($query) use ($request) {
        $query->where('is_active', $request->boolean('is_active'));
    })
    ->latest()
    ->paginate(20);
```

Ще коротше:

```php
$users = User::query()
    ->when($request->role, fn ($query, $role) => $query->where('role', $role))
    ->when($request->search, function ($query, $search) {
        $query->where(function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        });
    })
    ->paginate(20);
```

---

## 13. Запит для списку товарів з фільтрами

```php
$products = Product::query()
    ->with(['category'])
    ->when($request->category_id, function ($query, $categoryId) {
        $query->where('category_id', $categoryId);
    })
    ->when($request->min_price, function ($query, $minPrice) {
        $query->where('price', '>=', $minPrice);
    })
    ->when($request->max_price, function ($query, $maxPrice) {
        $query->where('price', '<=', $maxPrice);
    })
    ->when($request->search, function ($query, $search) {
        $query->where('name', 'like', "%{$search}%");
    })
    ->where('is_active', true)
    ->latest()
    ->paginate(24);
```

---

## 14. Запит для адмінки: користувачі + статистика

```php
$users = User::query()
    ->select(['id', 'name', 'email', 'created_at'])
    ->withCount([
        'orders',
        'posts',
        'comments',
    ])
    ->withSum('orders', 'total_price')
    ->when($request->search, function ($query, $search) {
        $query->where(function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        });
    })
    ->when($request->role, fn ($query, $role) => $query->where('role', $role))
    ->latest()
    ->paginate(25);
```

---

## 15. Складніший запит: замовлення з товарами, користувачем і фільтрами

```php
$orders = Order::query()
    ->with([
        'user:id,name,email',
        'items.product:id,name,price',
    ])
    ->when($request->status, function ($query, $status) {
        $query->where('status', $status);
    })
    ->when($request->date_from, function ($query, $dateFrom) {
        $query->whereDate('created_at', '>=', $dateFrom);
    })
    ->when($request->date_to, function ($query, $dateTo) {
        $query->whereDate('created_at', '<=', $dateTo);
    })
    ->when($request->min_total, function ($query, $minTotal) {
        $query->where('total_price', '>=', $minTotal);
    })
    ->when($request->search, function ($query, $search) {
        $query->whereHas('user', function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        });
    })
    ->latest()
    ->paginate(30);
```

---

## 16. Запит з `join`

Eloquent-зв’язки часто зручніші, але іноді `join` корисний для сортування або фільтрації.

```php
$orders = Order::query()
    ->select('orders.*', 'users.name as user_name')
    ->join('users', 'users.id', '=', 'orders.user_id')
    ->where('orders.status', 'paid')
    ->orderBy('users.name')
    ->paginate(20);
```

---

## 17. Aggregation: `groupBy`

### Продажі по днях

```php
$sales = Order::query()
    ->selectRaw('DATE(created_at) as date')
    ->selectRaw('COUNT(*) as orders_count')
    ->selectRaw('SUM(total_price) as total_revenue')
    ->where('status', 'paid')
    ->groupByRaw('DATE(created_at)')
    ->orderBy('date', 'desc')
    ->get();
```

### Топ товарів за кількістю продажів

```php
$products = OrderItem::query()
    ->select('product_id')
    ->selectRaw('SUM(quantity) as total_quantity')
    ->selectRaw('SUM(quantity * price) as total_revenue')
    ->with('product:id,name')
    ->groupBy('product_id')
    ->orderByDesc('total_quantity')
    ->limit(10)
    ->get();
```

---

## 18. Великий production-like запит для dashboard

Наприклад, треба отримати статистику замовлень за період.

```php
$stats = Order::query()
    ->where('status', 'paid')
    ->when($request->date_from, function ($query, $dateFrom) {
        $query->whereDate('created_at', '>=', $dateFrom);
    })
    ->when($request->date_to, function ($query, $dateTo) {
        $query->whereDate('created_at', '<=', $dateTo);
    })
    ->selectRaw('COUNT(*) as orders_count')
    ->selectRaw('SUM(total_price) as total_revenue')
    ->selectRaw('AVG(total_price) as average_order_value')
    ->first();
```

---

## 19. Складний список замовлень для адмінки

```php
$orders = Order::query()
    ->select([
        'orders.id',
        'orders.user_id',
        'orders.status',
        'orders.total_price',
        'orders.created_at',
    ])
    ->with([
        'user:id,name,email',
    ])
    ->withCount('items')
    ->when($request->search, function ($query, $search) {
        $query->where(function ($query) use ($search) {
            $query->where('orders.id', $search)
                ->orWhereHas('user', function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
        });
    })
    ->when($request->status, function ($query, $status) {
        $query->where('orders.status', $status);
    })
    ->when($request->date_from, function ($query, $dateFrom) {
        $query->whereDate('orders.created_at', '>=', $dateFrom);
    })
    ->when($request->date_to, function ($query, $dateTo) {
        $query->whereDate('orders.created_at', '<=', $dateTo);
    })
    ->when($request->sort === 'total_price', function ($query) use ($request) {
        $query->orderBy('orders.total_price', $request->direction ?? 'desc');
    }, function ($query) {
        $query->latest('orders.created_at');
    })
    ->paginate(30);
```

---

## 20. Обробка великих обсягів: `chunk`

Коли записів дуже багато, не варто робити `get()`.

```php
User::where('is_active', true)
    ->chunk(500, function ($users) {
        foreach ($users as $user) {
            // Обробка користувача
        }
    });
```

---

## 21. Краще для великих таблиць: `chunkById`

```php
User::where('is_active', true)
    ->chunkById(500, function ($users) {
        foreach ($users as $user) {
            // Обробка користувача
        }
    });
```

Це безпечніше, ніж звичайний `chunk`, якщо дані можуть змінюватися під час обробки.

---

## 22. Дуже великі дані: `cursor`

```php
foreach (User::where('is_active', true)->cursor() as $user) {
    // Обробка по одному запису
}
```

`cursor()` не тримає всю колекцію в пам’яті.

---

## 23. Приклад з scope

У моделі:

```php
class Post extends Model
{
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeSearch($query, ?string $search)
    {
        return $query->when($search, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        });
    }
}
```

Використання:

```php
$posts = Post::query()
    ->published()
    ->search($request->search)
    ->latest()
    ->paginate(12);
```

---

## 24. Приклад “чистого” запиту для API endpoint

```php
public function index(Request $request)
{
    $posts = Post::query()
        ->select(['id', 'user_id', 'title', 'slug', 'created_at'])
        ->with([
            'user:id,name',
        ])
        ->withCount('comments')
        ->where('is_published', true)
        ->when($request->search, function ($query, $search) {
            $query->where('title', 'like', "%{$search}%");
        })
        ->when($request->user_id, function ($query, $userId) {
            $query->where('user_id', $userId);
        })
        ->latest()
        ->paginate($request->integer('per_page', 15));

    return response()->json($posts);
}
```

---

## 25. Приклад великого запиту з окремим Query Object

Коли запит стає великим, краще винести його в окремий клас.

```php
class OrderQuery
{
    public function build(Request $request)
    {
        return Order::query()
            ->select([
                'orders.id',
                'orders.user_id',
                'orders.status',
                'orders.total_price',
                'orders.created_at',
            ])
            ->with([
                'user:id,name,email',
                'items.product:id,name',
            ])
            ->withCount('items')
            ->when($request->status, function ($query, $status) {
                $query->where('orders.status', $status);
            })
            ->when($request->search, function ($query, $search) {
                $query->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->date_from, function ($query, $dateFrom) {
                $query->whereDate('orders.created_at', '>=', $dateFrom);
            })
            ->when($request->date_to, function ($query, $dateTo) {
                $query->whereDate('orders.created_at', '<=', $dateTo);
            })
            ->latest('orders.created_at');
    }
}
```

В контролері:

```php
public function index(Request $request, OrderQuery $orderQuery)
{
    $orders = $orderQuery
        ->build($request)
        ->paginate(30);

    return OrderResource::collection($orders);
}
```

---

## Що важливо пам’ятати

Для маленьких запитів нормально використовувати:

```php
User::where('email', $email)->first();
```

Для середніх запитів краще:

```php
User::query()
    ->when(...)
    ->with(...)
    ->paginate();
```

Для великих запитів краще розділяти логіку на:

```text
Scopes
Query Objects
Filters
Repositories / Services
API Resources
```

І головне: не робити так на великих таблицях:

```php
$users = User::all();
```

Краще:

```php
$users = User::query()
    ->where('is_active', true)
    ->paginate(50);
```
