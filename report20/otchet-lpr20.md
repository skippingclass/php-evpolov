# Лабораторно-практическая работа № 20

## Разработка REST API сервера на Laravel

**Выполнил:** Евполов Владислав  
**Группа:** П-24-67б  
**Дисциплина:** Web-программирование  
**Вариант V = 9:** Ресторан (`MenuSection` — раздел меню, `Dish` — блюдо, `Ingredient` — ингредиент)  
**Формат ответа API:** Формат **C** (`9 mod 3 = 0`) · **Агрегат статистики:** `max` (`9 mod 4 = 1`) по полю `price`

---

## 1. Карточка персональных параметров и лист КТ

| Параметр | Значение |
|---|---|
| ФИО | Евполов Владислав |
| Группа | П-24-67б |
| N | 9 |
| V = ((N − 1) mod 30) + 1 | 9 — Ресторан |
| SLUG | evpolov |
| PORT = 8100 + N | 8109 |
| ITEMS = 5 + (N mod 3) | 5 |
| CODE_L = 2 + (N mod 2) | 3 |
| CODE_D = 2 + (N mod 4) | 3 |
| DB = lpr_ + SLUG | lpr_evpolov |
| PER_PAGE = 3 + (N mod 4) | 4 |
| MIN_LEN = 2 + (N mod 3) | 2 |
| STR_LEN = 100 + 3·N | 127 |
| SEED = 12 + N | 21 |
| PARENTS = 3 + (N mod 3) | 3 |
| ON_DELETE (N нечётный) | cascade |
| SORT (N нечётный) | по основному строковому полю А→Я (`name` `asc`) |
| FORMAT = N mod 3 | 0 → **C** (`snake_case`, bool `"yes"` / `"no"`, `payload`, `page`, `invalid`, `timestamp`, `sign`) |
| STAT = N mod 4 | 1 → **max** (по полю `price`) |
| Код занятия | D3-VUMO |
| URL API | `http://127.0.0.1:8109/api` |

### Лист контрольных точек

| КТ | Что показано | Время | Подпись преподавателя |
|---|---|---|---|
| 20.1 | Запуск коллекции API-запросов в Bruno/Postman; ответы 200/201/204/401/404/405/422 в формате **C** (`sign: "evpolov/D3-VUMO"`), задания ⭐ (статистика `max(price)`, журнал `api_logs`, аутентификация Sanctum), файл `git-log-lpr20.txt` | 21.12.2026 | |

**Особенности формата C (`N mod 3 = 0`):**
- Ключи записей в `snake_case` (`weight_g`, `is_vegan`, `menu_section`, `sort_order`).
- Логические значения сериализуются строками `"yes"` / `"no"` (`is_vegan: "yes"` / `"no"`), причём на входе `DishApiRequest` принимает как `true`/`false`, так и `"yes"`/`"no"`.
- Успешный ответ: `code`, `payload`, `timestamp` (ISO 8601), `sign` (`"evpolov/D3-VUMO"`), для списка дополнительно объект `page` (`number`, `size`, `total_items`, `total_pages`).
- Ошибка: `code` (совпадает с HTTP-статусом), `payload: null`, `error`, `timestamp`, `sign`; ключ `invalid` с ошибками полей включается **только для кода 422**.

---

## 2. Наблюдения 1–3

### Наблюдение 1. Проверка подключения API (`GET /api/ping`)

Запрос `GET {{base_url}}/ping` (`http://127.0.0.1:8109/api/ping`) выполнен в клиенте Bruno:
- **Статус:** `200 OK`
- **Время ответа:** `73 ms`, размер: `92 B`
- **Тело ответа:**
```json
{
  "message": "pong",
  "time": "2026-12-21T05:41:51+00:00",
  "student": "evpolov",
  "lesson": "D3-VUMO"
}
```
- **Заголовок ответа `Content-Type`:** `application/json` (а также собственный заголовок `X-Student: evpolov`, добавляемый middleware `LogApiRequest`).

![Наблюдение 1: GET /api/ping в Bruno (200 OK)](screenshots/00-ping.png)

---

### Наблюдение 2. Прогон коллекции запросов и повторный запуск

Коллекция **`LPR20 Евполов`** содержит 13 запросов (базовые 8 из методички + `ping`, `login`, `dishes-stats`, `401 без токена`, `405 без id`) и полностью покрыта автоматическими проверками (в Bruno, Postman и `tests/Feature/DishApiTest.php` — 5 тестов, 71 assertion, 208 ms).

**Что происходит при запуске коллекции второй раз подряд?**
- Если запускать всю коллекцию целиком по порядку (с выбранным окружением `LPR20 evpolov`, где автоматически подставляются `token` из шага `01` и `item_id` из шага `03`), то **все тесты проходят повторно без ошибок**: шаг `08 DELETE /api/dishes/{{item_id}}` удаляет созданное на шаге `03` блюдо, поэтому на следующем прогоне создание блюда с тем же названием снова завершается кодом `201 Created`.
- Если же шаг `08 DELETE` не был выполнен (или блюдо с таким `name` в том же `menu_section_id` уже осталось в БД), то при повторном запуске **упадёт шаг `03 POST Создать блюдо`**: вместо `201` сервер вернёт `422 Unprocessable Entity` с ошибкой уникальности `Rule::unique('dishes')->where('menu_section_id', ...)` («В этом разделе меню уже есть блюдо с таким названием»).
- Если при ручном запуске не выбрано окружение (`No Environment`), то изменяющие запросы без переданного `token` возвращают `401 Unauthorized` (что зафиксировано на скриншоте `03`).

---

### Наблюдение 3. Анализ ответов PUT vs PATCH, PATCH без id и битого JSON

1. **Почему запрос `PUT /api/dishes/{id}` с одним полем вернул `422`, а `PATCH /api/dishes/{id}` с одним полем — `200`?**  
   По спецификации REST метод `PUT` означает **полную замену** ресурса, а `PATCH` — **частичное обновление**. В `DishApiRequest::rules()` это реализовано строкой:
   ```php
   $required = $this->isMethod('PATCH') ? 'sometimes' : 'required';
   ```
   При `PATCH` (`06-patch-dish-200.png`) правило `sometimes` проверяет только те поля, которые реально переданы в теле запроса (в нашем случае `price: 620`), поэтому блюдо с `id = 3` успешно обновилось и вернуло `200 OK`. При `PUT` (`07-put-dish-422.png`) для всех обязательных полей действует правило `required`, поэтому отсутствие `menu_section_id`, `name`, `weight_g` и `calories` закономерно привело к ответу `422 Unprocessable Entity` с перечислением недостающих полей в ключе `invalid`.

2. **Что вернёт `PATCH {{base_url}}/dishes` (без `id`) и почему?**  
   Сервер возвращает **`405 Method Not Allowed`** (`12-patch-no-id-405.png`):
   ```json
   {
     "code": 405,
     "payload": null,
     "error": "Метод не поддерживается для этого адреса",
     "timestamp": "2026-12-21T05:46:53+00:00",
     "sign": "evpolov/D3-VUMO"
   }
   ```
   Причина: URI `/api/dishes` существует в таблице маршрутов (для него зарегистрированы `GET`, `HEAD` и `POST`), но метод `PATCH` для коллекции без идентификатора не зарегистрирован — он определён только для конкретного ресурса `/api/dishes/{dish}`. Маршрутизатор Laravel выбрасывает `MethodNotAllowedHttpException` (подкласс `HttpException` с кодом 405), а наш обработчик в `bootstrap/app.php` форматирует его в формат **C**.

3. **Что вернёт `POST /api/dishes` с битым JSON `{"name":` и почему не `400`?**  
   Сервер возвращает **`422 Unprocessable Entity`** (а не `400 Bad Request`) с ошибками валидации `required` для всех обязательных полей (`menu_section_id`, `name`, `weight_g`, `price`, `calories`) в ключе `invalid`.  
   Причина: Laravel при декодировании тела запроса вызывает `json_decode($content, true)` без флага `JSON_THROW_ON_ERROR`. Для синтаксически некорректной строки `{"name":` функция возвращает `null`, поэтому `Request::json()` формирует пустой `InputBag([])`. Далее запрос доходит до `DishApiRequest`, валидатор не находит ни одного обязательного поля и выбрасывает `ValidationException` (код `422`), который перехватывается обработчиком в `bootstrap/app.php`.

---

## 3. Журнал ошибок

### Ошибка 1. `401 Unauthorized` при выполнении `POST /api/dishes` в Bruno

- **Симптом:** При отправке запроса `03 POST Создать блюдо` (`POST {{base_url}}/dishes`) сервер вернул статус `401 Unauthorized` и тело:
  `{"code":401,"payload":null,"error":"Требуется аутентификация","timestamp":"2026-12-21T05:42:11+00:00","sign":"evpolov/D3-VUMO"}`.
- **Причина:** В интерфейсе Bruno в правом верхнем углу было выбрано `No Environment`, поэтому переменная `{{token}}`, полученная на шаге `01 Login (Sanctum)`, не подставилась в заголовок `Authorization: Bearer {{token}}`. Поскольку изменяющие маршруты защищены middleware `auth:sanctum`, Laravel отклонил запрос с `AuthenticationException` (401).
- **Исправление:** Выбрано окружение `LPR20 evpolov` / задана переменная `token` во вкладке `Vars` (Bearer-токен из ответа `POST /api/login`), после чего запросы `POST`, `PATCH`, `PUT` и `DELETE` начали проходить аутентификацию Sanctum.

![Ошибка 1: 401 Unauthorized при отсутствии Bearer-токена](screenshots/03-post-create-dish-401.png)

### Ошибка 2. `Could not open input file: vendor/phpunit/phpunit/phpunit` при запуске тестов

- **Симптом:** При выполнении `php lpr-evpo\artisan test --filter=DishApiTest` из корневого каталога репозитория `C:\OSPanel\home\kife-lpr20` команда завершилась с кодом 1 и ошибкой `Could not open input file: vendor/phpunit/phpunit/phpunit`.
- **Причина:** Команда `artisan test` запускает дочерний процесс PHPUnit по относительному пути `vendor/phpunit/phpunit/phpunit` от текущей рабочей директории терминала, а сам Laravel-проект расположен в подпапке `lpr-evpo/`.
- **Исправление:** Выполнен переход в каталог проекта (`cd lpr-evpo`) перед запуском `php artisan test --filter=DishApiTest`, после чего все 5 Feature-тестов (71 assertion) успешно прошли за 208 мс.

### Ошибка 3. `422 Unprocessable Entity` при отправке неполных данных (`POST {}` и `PUT` с одним полем)

- **Симптом:** При отправке `POST /api/dishes` с телом `{}` (`04-post-empty-body-422.png`) и `PUT /api/dishes/5` с одним полем (`07-put-dish-422.png`) сервер вернул `422 Unprocessable Entity` со списком ошибок в ключе `invalid`.
- **Причина:** Ожидаемое срабатывание серверной валидации `DishApiRequest` — для `POST` и `PUT` все основные поля (`menu_section_id`, `name`, `weight_g`, `price`, `calories`) имеют правило `required`.
- **Исправление:** Для частичного обновления одного поля используется метод `PATCH` (`06-patch-dish-200.png`), а для создания / полной замены передаются все обязательные поля JSON-тела.

---

## 4. Таблица эндпоинтов REST API

Базовый URL: `http://127.0.0.1:8109/api`. Все ответы содержат заголовок `Content-Type: application/json` и `X-Student: evpolov`.

| Метод | Адрес | Авторизация | Параметры / пример тела | Коды ответа |
|---|---|---|---|---|
| `GET` | `/api/ping` | нет | — | `200` |
| `POST` | `/api/login` | нет | `{"email":"evpolov@example.com","password":"password123"}` | `200`, `401`, `422` |
| `GET` | `/api/dishes` | нет | `?q=&menu_section_id=&sort=-price&per_page=4&page=1` | `200`, `422` |
| `GET` | `/api/dishes/{dish}` | нет | параметр пути `{dish}` (id блюда) | `200`, `404` |
| `POST` | `/api/dishes` | Bearer (Sanctum) | `{"menu_section_id":1,"name":"Ризотто с белыми грибами","description":"...","weight_g":320,"price":580,"calories":490,"is_vegan":"yes"}` | `201` (+ `Location`), `401`, `422` |
| `PUT` | `/api/dishes/{dish}` | Bearer (Sanctum) | параметр пути `{dish}` + полное JSON-тело всех обязательных полей | `200`, `401`, `404`, `422` |
| `PATCH` | `/api/dishes/{dish}` | Bearer (Sanctum) | параметр пути `{dish}` + 1 или несколько полей, напр. `{"price":620}` | `200`, `401`, `404`, `422` |
| `DELETE` | `/api/dishes/{dish}` | Bearer (Sanctum) | параметр пути `{dish}` | `204` (пустое тело), `401`, `404` |
| `GET` | `/api/dishes-stats` | нет | — (агрегат `STAT = max` по `price` всего и по `MenuSection`) | `200` |

Вывод `php artisan route:list --path=api`:
```text
  GET|HEAD   api/dishes ............ api.dishes.index › Api\DishController@index
  POST       api/dishes ............ api.dishes.store › Api\DishController@store
  GET|HEAD   api/dishes-stats ...... api.dishes.stats › Api\DishController@stats
  GET|HEAD   api/dishes/{dish} ..... api.dishes.show › Api\DishController@show
  PUT|PATCH  api/dishes/{dish} ..... api.dishes.update › Api\DishController@update
  DELETE     api/dishes/{dish} ..... api.dishes.destroy › Api\DishController@destroy
  POST       api/login ............. api.login › Api\AuthController@login
  GET|HEAD   api/ping .............. routes/api.php:7
```

---

## 5. Листинги исходного кода

### `lpr-evpo/routes/api.php`

```php
<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DishController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', fn () => response()->json([
    'message' => 'pong',
    'time' => now()->toIso8601String(),
    'student' => config('lab.slug'),
    'lesson' => config('lab.code'),
]));

Route::post('/login', [AuthController::class, 'login'])->name('api.login');

Route::name('api.')->group(function () {
    Route::get('/dishes-stats', [DishController::class, 'stats'])->name('dishes.stats');
    Route::apiResource('dishes', DishController::class)->only(['index', 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('dishes', DishController::class)->only(['store', 'update', 'destroy']);
    });
});
```

### `lpr-evpo/bootstrap/app.php`

```php
<?php

use App\Http\Middleware\LogApiRequest;
use App\Support\ApiFormat;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [
            LogApiRequest::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return ApiFormat::error('Требуется аутентификация', 401);
            }
        });

        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                return ApiFormat::error('Ошибка валидации данных', 422, $e->errors());
            }
        });

        $exceptions->render(function (HttpException $e, Request $request) {
            if ($request->is('api/*')) {
                $message = match ($e->getStatusCode()) {
                    404 => 'Ресурс не найден',
                    405 => 'Метод не поддерживается для этого адреса',
                    default => $e->getMessage() ?: 'Ошибка HTTP',
                };

                return ApiFormat::error($message, $e->getStatusCode());
            }
        });
    })->create();
```

### `lpr-evpo/app/Support/ApiFormat.php`

```php
<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

class ApiFormat
{
    public static function success(mixed $data, int $status = 200, array $extra = []): JsonResponse
    {
        $body = array_merge([
            'code' => $status,
            'payload' => $data,
            'timestamp' => now()->toIso8601String(),
            'sign' => config('lab.slug').'/'.config('lab.code'),
        ], $extra);

        return response()->json($body, $status, [], JSON_UNESCAPED_UNICODE);
    }

    public static function error(string $message, int $status, array $invalid = []): JsonResponse
    {
        $body = [
            'code' => $status,
            'payload' => null,
            'error' => $message,
        ];

        if ($status === 422 && $invalid) {
            $body['invalid'] = $invalid;
        }

        $body['timestamp'] = now()->toIso8601String();
        $body['sign'] = config('lab.slug').'/'.config('lab.code');

        return response()->json($body, $status, [], JSON_UNESCAPED_UNICODE);
    }
}
```

### `lpr-evpo/app/Http/Resources/DishResource.php`

```php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DishResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'weight_g' => (int) $this->weight_g,
            'price' => (float) $this->price,
            'calories' => (int) $this->calories,
            'is_vegan' => $this->is_vegan ? 'yes' : 'no',
            'menu_section' => [
                'id' => (int) $this->menu_section_id,
                'name' => $this->whenLoaded('menuSection', fn () => $this->menuSection->name),
                'sort_order' => $this->whenLoaded('menuSection', fn () => (int) $this->menuSection->sort_order),
            ],
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
```

### `lpr-evpo/app/Http/Controllers/Api/DishController.php`

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\DishApiRequest;
use App\Http\Resources\DishResource;
use App\Models\Dish;
use App\Models\MenuSection;
use App\Support\ApiFormat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DishController extends Controller
{
    // GET /api/dishes?q=&sort=-price&per_page=4
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'sort' => ['sometimes', 'in:name,-name,price,-price,weight_g,-weight_g,calories,-calories'],
            'per_page' => ['sometimes', 'integer', 'between:1,50'],
            'menu_section_id' => ['sometimes', 'integer', 'exists:menu_sections,id'],
        ]);

        $query = Dish::with('menuSection');

        if ($request->filled('q')) {
            $query->where('name', 'like', '%'.$request->query('q').'%');
        }

        if ($request->filled('menu_section_id')) {
            $query->where('menu_section_id', $request->integer('menu_section_id'));
        }

        $sort = $request->query('sort');
        $sort
            ? $query->orderBy(ltrim($sort, '-'), str_starts_with($sort, '-') ? 'desc' : 'asc')
            : $query->orderBy('name', 'asc'); // SORT по умолчанию для N = 9: по name А→Я

        $dishes = $query->paginate($request->integer('per_page', 4)); // PER_PAGE = 4

        return ApiFormat::success(DishResource::collection($dishes), 200, [
            'page' => [
                'number' => $dishes->currentPage(),
                'size' => $dishes->perPage(),
                'total_items' => $dishes->total(),
                'total_pages' => $dishes->lastPage(),
            ],
        ]);
    }

    // POST /api/dishes
    public function store(DishApiRequest $request): JsonResponse
    {
        $dish = Dish::create($request->validated())->load('menuSection');

        return ApiFormat::success(new DishResource($dish), 201)
            ->header('Location', route('api.dishes.show', $dish));
    }

    // GET /api/dishes/{dish}
    public function show(Dish $dish): JsonResponse
    {
        return ApiFormat::success(new DishResource($dish->load('menuSection')));
    }

    // PUT/PATCH /api/dishes/{dish}
    public function update(DishApiRequest $request, Dish $dish): JsonResponse
    {
        $dish->update($request->validated());

        return ApiFormat::success(new DishResource($dish->load('menuSection')));
    }

    // GET /api/dishes-stats
    public function stats(): JsonResponse
    {
        $total = Dish::count();
        $maxPrice = Dish::max('price');

        $bySections = MenuSection::withCount('dishes')
            ->withMax('dishes', 'price')
            ->orderBy('sort_order')
            ->get()
            ->map(fn (MenuSection $section) => [
                'id' => (int) $section->id,
                'name' => $section->name,
                'dishes_count' => (int) $section->dishes_count,
                'max_price' => $section->dishes_max_price !== null ? (float) $section->dishes_max_price : null,
            ])
            ->values();

        return ApiFormat::success([
            'total_dishes' => $total,
            'stat_type' => 'max', // STAT = 9 mod 4 = 1 -> max
            'field' => 'price',
            'max_price' => $maxPrice !== null ? (float) $maxPrice : null,
            'by_menu_section' => $bySections,
        ]);
    }

    // DELETE /api/dishes/{dish}
    public function destroy(Dish $dish): Response
    {
        $dish->delete();

        return response()->noContent(); // 204
    }
}
```

### `lpr-evpo/app/Http/Requests/Api/DishApiRequest.php`

```php
<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DishApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $dish = $this->route('dish');
        $dishId = $dish?->id;
        $required = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        return [
            'menu_section_id' => [$required, 'integer', 'exists:menu_sections,id'],
            'name' => [
                $required,
                'string',
                'min:2',   // MIN_LEN = 2
                'max:127', // STR_LEN = 127
                'regex:/^[\p{L}\d\s«»"\'().,-]+$/u',
                Rule::unique('dishes')
                    ->where('menu_section_id', $this->input('menu_section_id', $dish?->menu_section_id))
                    ->ignore($dishId),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'weight_g' => [$required, 'integer', 'between:10,5000'],
            'price' => [$required, 'numeric', 'between:1,100000'],
            'calories' => [$required, 'integer', 'between:0,5000'],
            'is_vegan' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Поле «:attribute» обязательно для заполнения.',
            'integer' => 'Поле «:attribute» должно быть целым числом.',
            'numeric' => 'Поле «:attribute» должно быть числом.',
            'boolean' => 'Поле «:attribute» должно быть логическим значением (true/false или yes/no).',
            'exists' => 'Выбранный раздел меню не существует в базе данных.',
            'name.min' => 'Название блюда должно содержать не менее :min символов.',
            'name.max' => 'Название блюда не может превышать :max символов.',
            'name.regex' => 'Название содержит недопустимые символы.',
            'name.unique' => 'В этом разделе меню уже есть блюдо с таким названием.',
            'between' => 'Поле «:attribute» должно быть в диапазоне от :min до :max.',
        ];
    }

    public function attributes(): array
    {
        return [
            'menu_section_id' => 'Раздел меню',
            'name' => 'Название',
            'description' => 'Описание',
            'weight_g' => 'Вес (г)',
            'price' => 'Цена (₽)',
            'calories' => 'Калорийность (ккал)',
            'is_vegan' => 'Веганское блюдо',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('is_vegan') && is_string($this->input('is_vegan'))) {
            $val = strtolower(trim($this->input('is_vegan')));
            if ($val === 'yes') {
                $this->merge(['is_vegan' => true]);
            } elseif ($val === 'no') {
                $this->merge(['is_vegan' => false]);
            }
        }
    }
}
```

### Задания повышенного уровня ⭐: `AuthController.php` и `LogApiRequest.php`

**`lpr-evpo/app/Http/Controllers/Api/AuthController.php`**
```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ApiFormat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return ApiFormat::error('Неверный email или пароль', 401);
        }

        $token = $user->createToken('postman')->plainTextToken;

        return ApiFormat::success([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => (int) $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }
}
```

**`lpr-evpo/app/Http/Middleware/LogApiRequest.php`**
```php
<?php

namespace App\Http\Middleware;

use App\Models\ApiLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogApiRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        $startedAt = microtime(true);

        /** @var Response $response */
        $response = $next($request);

        $durationMs = (int) round((microtime(true) - $startedAt) * 1000);

        try {
            ApiLog::create([
                'method' => $request->method(),
                'path' => '/'.ltrim($request->path(), '/'),
                'status_code' => $response->getStatusCode(),
                'duration_ms' => $durationMs,
            ]);
        } catch (\Throwable) {
            // Не ломаем ответ API, если таблица логов временно недоступна
        }

        $response->headers->set('X-Student', (string) config('lab.slug'));

        return $response;
    }
}
```

---

## 6. Скриншоты тестирования API в Bruno и файлы коллекций

Экспортированные файлы коллекций и окружений хранятся в проекте:
- **Postman:** `lpr-evpo/postman/LPR20_Evpolov.postman_collection.json`, `lpr-evpo/postman/LPR20_evpolov.postman_environment.json`
- **Bruno:** `lpr-evpo/bruno/LPR20_Evpolov/` (`bruno.json`, `collection.bru`, `environments/LPR20 evpolov.bru`, запросы `00-ping.bru` … `12-method-not-allowed.bru`)

Ниже приведены скриншоты выполнения всех запросов коллекции `LPR20 Евполов` в Bruno (везде видна подпись формата C `sign: "evpolov/D3-VUMO"`).

![01 Login (Sanctum): POST /api/login — 200 OK, выдача Bearer-токена](screenshots/01-login-sanctum.png)

![02 GET Список блюд: GET /api/dishes?per_page=2&sort=-price — 200 OK](screenshots/02-get-dishes-list.png)

![03 POST Создать блюдо: POST /api/dishes — 201 Created (id = 23, is_vegan: "yes")](screenshots/03-post-create-dish-201.png)

![04 POST Пустое тело: POST /api/dishes — 422 Unprocessable Entity (ключ invalid)](screenshots/04-post-empty-body-422.png)

![05 GET Одно блюдо: GET /api/dishes/1 — 200 OK (вложенный menu_section, is_vegan: "no")](screenshots/05-get-single-dish.png)

![06 PATCH Одно поле: PATCH /api/dishes/3 — 200 OK (цена обновлена до 620)](screenshots/06-patch-dish-200.png)

![07 PUT Одно поле: PUT /api/dishes/5 — 422 Unprocessable Entity](screenshots/07-put-dish-422.png)

![08 DELETE Удалить блюдо: DELETE /api/dishes/6 — 204 No Content (пустое тело)](screenshots/08-delete-dish-204.png)

![09 GET После удаления: GET /api/dishes/6 — 404 Not Found (без ключа invalid)](screenshots/09-get-after-delete-404.png)

![10 GET Статистика dishes-stats (⭐): max по price всего и по разделам меню — 200 OK](screenshots/10-get-dishes-stats.png)

![11 POST Без токена (⭐ Sanctum): POST /api/dishes — 401 Unauthorized](screenshots/11-post-no-token-401.png)

![12 PATCH Без id: PATCH /api/dishes — 405 Method Not Allowed](screenshots/12-patch-no-id-405.png)

---

## 7. Ответы на контрольные вопросы

1. **Какие принципы REST нарушает адрес `GET /api/deleteAlbum?id=5`?**  
   Нарушаются сразу два ключевых принципа REST:
   - *Ресурсно-ориентированные URI:* в пути указан глагол-действие (`deleteAlbum`), а не ресурс (должно быть `/api/albums/5`, в нашем варианте — `/api/dishes/5`).
   - *Корректное использование HTTP-методов:* для удаления используется метод `GET`, который по стандарту HTTP должен быть безопасным (safe) — не изменять состояние сервера. По REST действие задаётся методом `DELETE /api/dishes/5`.

2. **Чем отличаются коды 401 и 403? 404 и 405? Приведите примеры запросов к вашему API.**  
   - **401 Unauthorized** — клиент не аутентифицирован (не передан или недействителен Bearer-токен). Пример в нашем API: `POST /api/dishes` без заголовка `Authorization: Bearer ...` → `401` («Требуется аутентификация»).  
   - **403 Forbidden** — клиент аутентифицирован, но у него недостаточно прав (роли/политики) для данной операции (например, если бы удалять блюда мог только администратор, а запрос отправил обычный пользователь).  
   - **404 Not Found** — запрошенный ресурс или маршрут не существует. Пример в нашем API: `GET /api/dishes/6` после удаления блюда с `id = 6` → `404` («Ресурс не найден»).  
   - **405 Method Not Allowed** — сам адрес существует, но применённый HTTP-метод для него не разрешён. Пример в нашем API: `PATCH /api/dishes` (без `{dish}`) → `405` («Метод не поддерживается для этого адреса»).

3. **Зачем при создании возвращать 201 и заголовок `Location`?**  
   Код `201 Created` явно сообщает клиенту, что на сервере был создан новый ресурс (в отличие от общего `200 OK`). Заголовок `Location: http://127.0.0.1:8109/api/dishes/{id}` указывает канонический URI созданного ресурса, по которому клиент может сразу получить, обновить или удалить его, не конструируя URL вручную.

4. **Чем API Resource лучше, чем `return Dish::all();`?**  
   `DishResource` выступает слоем сериализации и даёт:
   - строгий контракт полей (можно переименовывать поля, скрывать служебные столбцы и не допускать случайной утечки данных при изменении схемы БД);
   - явное приведение типов (`(int)`, `(float)`, ISO 8601 для дат, а для нашего формата C — преобразование `is_vegan` в `"yes"` / `"no"`);
   - условную загрузку связей через `whenLoaded('menuSection', ...)` без проблемы N+1.

5. **Как работает `sometimes` и почему один Form Request подходит и для `PUT`, и для `PATCH`?**  
   Правило `sometimes` применяет остальные правила валидации к полю **только если этот ключ присутствует во входных данных**. В `DishApiRequest` переменная `$required = $this->isMethod('PATCH') ? 'sometimes' : 'required'` автоматически делает все обязательные поля проверяемыми всегда для `POST`/`PUT` (полное создание/замена) и опциональными для `PATCH` (частичное обновление), при этом все ограничения типа, диапазона, длины и уникальности остаются общими и не дублируются.

6. **Что такое идемпотентность? Какие из ваших запросов идемпотентны?**  
   Идемпотентность — свойство операции, при котором многократное выполнение одного и того же запроса приводит к тому же состоянию сервера, что и однократное выполнение.  
   - **Идемпотентны:** `GET /api/ping`, `GET /api/dishes`, `GET /api/dishes/{dish}`, `GET /api/dishes-stats` (также безопасны), `PUT /api/dishes/{dish}` (повторная полная замена оставляет те же значения), `DELETE /api/dishes/{dish}` (после первого удаления ресурса нет, повторные вызовы не меняют состояние БД, хотя возвращают `404`).  
   - **Не идемпотентны:** `POST /api/dishes` (создаёт новую запись при каждом вызове), `POST /api/login` (выдаёт новый токен), а `PATCH` в общем случае может быть неидемпотентным (хотя присваивание фиксированного значения вроде `{"price": 620}` фактически идемпотентно).

7. **Зачем маршрутам API префикс имён `name('api.')`? Что сломается без него?**  
   В проекте ЛПР № 19 в `routes/web.php` уже зарегистрированы веб-маршруты `Route::resource('dishes', ...)` с именами `dishes.index`, `dishes.store`, `dishes.update`, `dishes.destroy`. Без `Route::name('api.')` имена API-маршрутов совпали бы с веб-маршрутами и перезаписали бы их в таблице именованных маршрутов Laravel: вызовы `route('dishes.index')` в Blade-шаблонах стали бы вести на JSON-API `/api/dishes`, а `route('api.dishes.show', $dish)` в заголовке `Location` выбросил бы исключение `RouteNotFoundException`.

---

## 8. Приложения: история Git (`git-log-lpr20.txt`)

Полная история коммитов сохранена в файлах `git-log-lpr20.txt` (в корне проекта и в папке `report20/git-log-lpr20.txt`), а выводы консольных команд — в `report20/vyvody-komand.txt`.

Ключевые коммиты ЛПР № 20:
```text
ba762b6 ЛПР20 п.5: коллекция Postman
2b7b122 ЛПР20 ⭐: задания повышенного уровня
353a989 ЛПР20 п.4: ошибки в JSON
335a506 ЛПР20 п.3: API-контроллер
869c1c4 ЛПР20 п.2: формат ответа и ресурс
```
