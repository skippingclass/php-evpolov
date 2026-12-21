# Лабораторно-практическая работа № 18

## Основы разработки backend-приложения на Laravel

**Выполнил:** Евполов Владислав  
**Группа:** П-24-67б  
**Дисциплина:** Web-программирование  
**Вариант V = 9:** Ресторан (MenuSection — раздел меню, Dish — блюдо, Ingredient — ингредиент)

---

## 1. Карточка персональных параметров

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
| SORT (N нечётный) | по основному строковому полю А→Я (name) |
| FORMAT = N mod 3 | 0 → C |
| STAT = N mod 4 | 1 → max |
| Код занятия | LPR18-POPOV |
| APP_NAME | LPR evpolov |
| URL запуска | http://127.0.0.1:8109 |
| Первые 8 символов APP_KEY | NWDJixUx |

**Предметная область:** ресторан. Родительская сущность — `MenuSection` (раздел меню: `name`, `sort_order`), основная сущность — `Dish` (блюдо: `name` str(120), `weight_g` int, `price` dec, `calories` int, `is_vegan` bool). Сущность `Ingredient` относится к связи «многие-ко-многим» и будет использоваться в ЛПР № 19–20; в ЛПР № 18 реализованы разделы меню и блюда.

Коды блюд имеют формат 3 заглавные латинские буквы, дефис и 3 цифры: `SAL-101`, `SOU-201`, `HOT-302` и т. д.

**Отметки КТ:**

- КТ 18.1 — каталог с подвалом и кодом занятия: выполнено (скриншот 01).
- КТ 18.2 — работа POST-формы и объяснение `@csrf`: выполнено (скриншоты 10–11).

---

## 2. Наблюдение 1. `php artisan about` и `php artisan route:list`

Точная версия Laravel: **13.48.0**.  
Версия PHP: **8.4.19**.  
Первые 8 символов `APP_KEY` (после `base64:`): **NWDJixUx**.  
Команда `php artisan route:list` показала **12 маршрутов**.

Маршрут, объявленный не в `routes/web.php`: **`GET|HEAD up`** (health-check Laravel). Он подключается в `bootstrap/app.php` параметром `health: '/up'` в `withRouting(...)`. Также вне `web.php` подключаются служебные маршруты `storage/{path}` из `FilesystemServiceProvider`.

Фрагмент вывода `php artisan about`:

```text
Environment ..
 Application Name .. LPR evpolov
 Laravel Version .. 13.48.0
 PHP Version .. 8.4.19
 Composer Version .. -
 Environment .. local
 Debug Mode .. ENABLED
 URL .. 127.0.0.1:8109
 Maintenance Mode .. OFF
 Timezone .. UTC
 Locale .. ru

 Cache ..
 Config .. NOT CACHED
 Events .. NOT CACHED
 Routes .. NOT CACHED
 Views .. CACHED

 Drivers ..
 Broadcasting .. log
 Cache .. database
 Database .. sqlite
 Logs .. stack / single
 Mail .. log
 Queue .. database
 Session .. database
```

Фрагмент вывода `php artisan route:list`:

```text
 GET|HEAD / .. routes/web.php:7
 GET|HEAD catalog .. catalog.index › CatalogController@index
 GET|HEAD catalog/code/{code} .. catalog.code › CatalogController@byCode
 GET|HEAD catalog/section/{section?} .. catalog.section › CatalogController@bySection
 GET|HEAD catalog/stats .. catalog.stats › CatalogController@stats
 GET|HEAD catalog/{id} .. catalog.show › CatalogController@show
 GET|HEAD feedback .. feedback.form › PageController@feedbackForm
 POST feedback .. feedback.send › PageController@feedbackSend
 GET|HEAD hello/{name?} .. hello › routes/web.php:21
 GET|HEAD storage/{path} storage.local › FilesystemServiceProvider
 PUT storage/{path} storage.local.upload › FilesystemServiceProvider
 GET|HEAD up .. Illuminate\Foundation › HealthCheck

 Showing [12] routes
```

Проверка конфигурации:

```text
> php artisan tinker --execute="echo config('lab.code');"
LPR18-POPOV
```

---

## 3. Наблюдение 2. Маршрут `/hello/{name?}`

| Запрос | Код ответа | Текст ответа |
|---|---|---|
| `/hello` | 200 | `Привет, гость!` |
| `/hello/Vladislav` | 200 | `Привет, Vladislav!` |
| `/hello/Владислав` (до исправления, `whereAlpha`) | 404 | Not Found |
| `/hello/Владислав` (после исправления) | 200 | `Привет, Владислав!` |

**Объяснение.** Ограничение `whereAlpha('name')` задаёт регулярное выражение только для латинских букв `[a-zA-Z]+`, поэтому кириллическое имя не подходит под условие маршрута и Laravel возвращает 404 ещё до вызова замыкания.

**Решение.** Ограничение заменено на класс Unicode-букв `\p{L}`:

```php
Route::get('/hello/{name?}', function (string $name = 'гость') {
    return "Привет, {$name}!";
})->where('name', '[\p{L}]+')->name('hello');
```

Скриншот: `screenshots/08-hello-cyrillic.png`.

![Маршрут /hello с кириллическим именем](screenshots/08-hello-cyrillic.png)

---

## 4. Наблюдение 3. Каталог, поиск, коды ответов

| Запрос | Код ответа | Что показано |
|---|---|---|
| `/catalog?q=Цезарь` | 200 | Меню ресторана, одна строка — «Цезарь с курицей» (Салаты, 220 г, 520,00 ₽) |
| `/catalog/5` | 200 | Карточка «Паста карбонара» (HOT-302, Горячие блюда, 280 г, 690,00 ₽, 650 ккал, не веган) |
| `/catalog/6` | 404 | Своя страница 404 — записи с `id = 6` нет |
| `/catalog/abc` | 404 | 404 — маршрут не совпал |
| `/catalog/code/SOU-201` | 200 | Карточка «Борщ с говядиной» (Супы, 350 г, 390,00 ₽, 410 ккал) |
| `/catalog/code/sou-201` | 404 | 404 — строчные буквы не подходят под регулярку `[A-Z]{3}-[0-9]{3}` |

**Почему `/catalog/abc` даёт 404, хотя в контроллере нет проверки на буквы?**  
Потому что проверка выполняется на уровне маршрута ограничением `->whereNumber('id')`. Строка `abc` не соответствует регулярному выражению `[0-9]+`, поэтому маршрут `catalog/{id}` не считается совпавшим, и Laravel возвращает 404, не вызывая `CatalogController@show`.

Скриншоты:

- `screenshots/01-catalog.png` — основное меню;
- `screenshots/02-catalog-search.png` — поиск по фрагменту «Цезарь»;
- `screenshots/03-dish-show.png` — карточка блюда `/catalog/5`;
- `screenshots/04-dish-by-code.png` — поиск по коду `/catalog/code/SOU-201`;
- `screenshots/05-section-filter.png` — фильтр по разделу «Салаты»;
- `screenshots/09-404-custom.png` — своя страница 404 с запрошенным путём.

![Меню ресторана](screenshots/01-catalog.png)

![Поиск по фрагменту «Цезарь»](screenshots/02-catalog-search.png)

![Карточка блюда /catalog/5](screenshots/03-dish-show.png)

![Поиск блюда по коду /catalog/code/SOU-201](screenshots/04-dish-by-code.png)

![Фильтр по разделу «Салаты»](screenshots/05-section-filter.png)

![Своя страница 404](screenshots/09-404-custom.png)

---

## 5. Наблюдение 4. POST-форма обратной связи

### 1. Методы и коды двух запросов

```text
GET  /feedback -> 200 (открытие формы)
POST /feedback -> 302 (Location: http://127.0.0.1:8109/feedback)
GET  /feedback -> 200 (страница с сообщением)
```

**Почему запросов два?** Используется шаблон PRG (Post/Redirect/Get): после POST контроллер возвращает `redirect()->route('feedback.form')->with('status', ...)`. Браузер выполняет новый GET на `/feedback`. Это защищает от повторной отправки формы при обновлении страницы и позволяет показать flash-сообщение один раз.

### 2. Удаление `@csrf`

При отправке формы без `@csrf` сервер возвращает **419 Page Expired** (CSRF token mismatch). В исходном коде страницы директива `@csrf` превращается в скрытое поле:

```html
<input type="hidden" name="_token" value="..." autocomplete="off">
```

`@csrf` вставляет CSRF-токен текущей сессии. При отправке формы middleware проверяет его и при несовпадении/отсутствии отклоняет запрос с кодом 419.

### 3. Текст `<b>жирный</b>`

Текст выводится как обычные символы `<b>жирный</b>`, не превращаясь в жирный шрифт. В HTML-исходнике он экранирован:

```html
&lt;b&gt;жирный&lt;/b&gt;
```

Blade-конструкция `{{ ... }}` выполняет `htmlspecialchars`, поэтому HTML-теги из пользовательского ввода не исполняются (защита от XSS).

Скриншоты:

- `screenshots/10-feedback-form.png` — заполненная форма;
- `screenshots/11-feedback-sent.png` — форма после отправки с сообщением об успехе.

![Заполненная форма обратной связи](screenshots/10-feedback-form.png)

![Форма после отправки: сообщение об успехе](screenshots/11-feedback-sent.png)

---

## 6. Журнал ошибок

### Ошибка 1. Composer не запускал Laravel на PHP 8.3

**Вывод терминала:**

```text
C:\OSPanel\home\kife-lpr18\lpr-evpo> C:\OSPanel\modules\PHP-8.3\php.exe artisan about

Fatal error: Uncaught RuntimeException: Composer detected issues in your platform:
Your Composer dependencies require a PHP version ">= 8.4.1". You are running 8.3.30.
in C:\OSPanel\home\kife-lpr18\lpr-evpo\vendor\composer\platform_check.php:22
```

**Причина:** Laravel 13 требует PHP не ниже 8.4.1, а в OSPanel для проекта был выбран PHP 8.3.30.

**Решение:** переключил проект на PHP 8.4 и выполняю команды через `C:\OSPanel\modules\PHP-8.4\php.exe`. Версия PHP в проекте — 8.4.19.

Скриншот: `screenshots/12-error-php83.png`.

![Ошибка запуска Laravel на PHP 8.3](screenshots/12-error-php83.png)

### Ошибка 2. `Could not open input file: artisan`

**Вывод терминала:**

```text
C:\OSPanel\home\kife-lpr18> C:\OSPanel\modules\PHP-8.4\php.exe artisan about
Could not open input file: artisan
```

**Причина:** команда `artisan` была запущена из корня Git-репозитория `kife-lpr18`, а файл `artisan` находится в каталоге Laravel-проекта `lpr-evpo`.

**Решение:** перешёл в каталог проекта и повторил команду:

```text
C:\OSPanel\home\kife-lpr18> cd lpr-evpo
C:\OSPanel\home\kife-lpr18\lpr-evpo> C:\OSPanel\modules\PHP-8.4\php.exe artisan about
```

Скриншот: `screenshots/13-error-root-artisan.png`.

![Ошибка запуска artisan из корня репозитория](screenshots/13-error-root-artisan.png)

### Результат тестов

После исправления ошибок и реализации варианта тесты проходят: **12 passed, 40 assertions**.

Скриншот: `screenshots/14-tests-passed.png`.

![Успешный запуск тестов](screenshots/14-tests-passed.png)

---

## 7. Задания повышенного уровня

1. **`/catalog/stats`** — выводит количество блюд, среднюю, минимальную и максимальную цену через методы коллекции `count()`, `avg()`, `min()`, `max()`:

   - количество блюд — **5**;
   - средняя цена — **674,00 ₽**;
   - минимальная цена — **390,00 ₽**;
   - максимальная цена — **1 290,00 ₽**.

   Маршрут `/catalog/stats` объявлен в `routes/web.php` раньше динамического `/catalog/{id}`, чтобы не возникало конфликта. Скриншот: `screenshots/07-stats.png`.

2. **`/catalog/section` без параметра** — выводит разделы меню, отсортированные по `sort_order`, со ссылками на фильтр: `collect($this->sections())->sortBy('sort_order')->pluck('name')->values()`. Скриншот: `screenshots/06-sections-list.png`; фильтр по разделу «Салаты» — `screenshots/05-section-filter.png`.

3. **Своя страница 404** — `resources/views/errors/404.blade.php` наследует `layouts.app`, показывает `request()->path()` и ФИО/группу. Скриншот: `screenshots/09-404-custom.png`.

![Статистика меню](screenshots/07-stats.png)

![Список разделов меню](screenshots/06-sections-list.png)

---

## 8. Ответы на контрольные вопросы

**1. Опишите путь запроса `GET /catalog/2`: какие файлы участвуют и в каком порядке.**

Браузер → `public/index.php` → `bootstrap/app.php` (создание приложения, подключение `routes/web.php` через `withRouting`) → middleware группы `web` → `routes/web.php`: маршрут `catalog/{id}` с ограничением `whereNumber('id')` и действием `CatalogController@show` → `app/Http/Controllers/CatalogController.php`, метод `show(2)` → выборка записи из массива `dishes()` через коллекцию `firstWhere('id', 2)` (находится «Греческий салат») → возврат `view('catalog.show', [...])` → Blade-шаблон `resources/views/catalog/show.blade.php`, который подключает макет `resources/views/layouts/app.blade.php` → готовый HTML-ответ браузеру.

**2. Почему `.env` не хранится в Git? Для чего нужен `.env.example`?**

`.env` содержит настройки конкретной машины и секреты: `APP_KEY`, пароли БД и почты, локальные URL. Эти данные у каждого разработчика/сервера свои, их нельзя коммитить в репозиторий. `.env.example` — шаблон со списком необходимых переменных без секретов; по нему новый разработчик создаёт свой `.env` командой `cp .env.example .env` и заполняет значения.

**3. Чем `config('lab.code')` отличается от `env('LAB_CODE')`? Что изменится после `php artisan config:cache`?**

`env('LAB_CODE')` читает значение непосредственно из `.env` (точнее, из окружения процесса). `config('lab.code')` читает значение из массива конфигурации, который формируется файлом `config/lab.php` (в нём вызывается `env('LAB_CODE', ...)`). После `php artisan config:cache` все конфигурационные файлы один раз выполняются и кэшируются в `bootstrap/cache/config.php`; `.env` больше не загружается. Поэтому `config('lab.code')` продолжит возвращать закэшированное значение, а `env('LAB_CODE')` вернёт `null`. Изменения в `.env` после кэширования не подействуют, пока не выполнить `php artisan config:clear` (или заново `config:cache`).

**4. Чем отличаются `$request->query('x')` и `$request->input('x')`?**

`$request->query('x')` читает параметр только из строки запроса (GET-параметры, например `?x=1`). `$request->input('x')` читает входные данные запроса в целом: сначала из тела запроса (POST-поля), а также из query-параметров. То есть `input()` универсален для GET и POST, а `query()` — только для query string.

**5. Почему после POST-формы возвращается `redirect()`, а не `view()`?**

Чтобы реализовать шаблон PRG (Post/Redirect/Get): после успешной обработки POST браузер перенаправляется на GET-страницу. При обновлении страницы браузер повторит GET, а не POST, поэтому форма не отправится повторно. Кроме того, у страницы становится обычный URL, а flash-сообщение `with('status', ...)` показывается один раз.

**6. Что такое CSRF-атака и как `@csrf` от неё защищает?**

CSRF (Cross-Site Request Forgery) — атака, при которой сторонний сайт заставляет браузер уже авторизованного пользователя отправить поддельный запрос на доверенный сайт; браузер автоматически прикладывает cookies сессии. Laravel защищается CSRF-токеном: `@csrf` добавляет в форму скрытое поле `_token` со случайным токеном текущей сессии. При POST middleware сравнивает токен из запроса с токеном сессии; без совпадения возвращается 419. Сторонний сайт не может прочитать токен из-за политики Same-Origin Policy, поэтому не может подделать корректный запрос.

**7. Что будет, если в `web.php` убрать `whereNumber('id')` и открыть `/catalog/abc`?**

Запрос совпадёт с маршрутом `catalog/{id}`, и Laravel вызовет `CatalogController@show('abc')`. Так как в методе объявлен тип `int $id`, PHP выбросит `TypeError` (строка `abc` не является числом), и пользователь получит ответ **500 Internal Server Error** (при включённом debug — страницу ошибки Laravel). Если бы типизация `int` отсутствовала, `firstWhere('id', 'abc')` вернул бы `null`, и `abort_if(! $dish, 404)` дал бы 404. Ограничение `whereNumber('id')` как раз не пускает нечисловые значения в контроллер.

---

## 9. Листинги файлов

### `routes/web.php`

```php
<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('catalog.index'));

Route::prefix('catalog')->name('catalog.')->controller(CatalogController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/stats', 'stats')->name('stats');
    Route::get('/section/{section?}', 'bySection')->name('section');
    Route::get('/code/{code}', 'byCode')
        ->where('code', '[A-Z]{3}-[0-9]{3}')->name('code');
    Route::get('/{id}', 'show')->whereNumber('id')->name('show');
});

Route::get('/feedback', [PageController::class, 'feedbackForm'])->name('feedback.form');
Route::post('/feedback', [PageController::class, 'feedbackSend'])->name('feedback.send');

Route::get('/hello/{name?}', function (string $name = 'гость') {
    return "Привет, {$name}!";
})->where('name', '[\p{L}]+')->name('hello');
```

### `config/lab.php`

```php
<?php
return [
    'student' => env('LAB_STUDENT', 'Не указан'),
    'slug' => env('LAB_SLUG', 'unknown'),
    'group' => env('LAB_GROUP', ''),
    'number' => (int) env('LAB_N', 0),
    'code' => env('LAB_CODE', '—'),
];
```

### `app/Http/Controllers/CatalogController.php`

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    // Временное хранилище: в ЛПР № 19 его заменит база данных
    private function sections(): array
    {
        return [
            ['name' => 'Салаты', 'sort_order' => 1],
            ['name' => 'Супы', 'sort_order' => 2],
            ['name' => 'Горячие блюда', 'sort_order' => 3],
        ];
    }

    private function dishes(): array
    {
        return [
            [
                'id' => 1,
                'code' => 'SAL-101',
                'name' => 'Цезарь с курицей',
                'section' => 'Салаты',
                'weight_g' => 220,
                'price' => 520.00,
                'calories' => 340,
                'is_vegan' => false,
            ],
            [
                'id' => 2,
                'code' => 'SAL-102',
                'name' => 'Греческий салат',
                'section' => 'Салаты',
                'weight_g' => 250,
                'price' => 480.00,
                'calories' => 280,
                'is_vegan' => true,
            ],
            [
                'id' => 3,
                'code' => 'SOU-201',
                'name' => 'Борщ с говядиной',
                'section' => 'Супы',
                'weight_g' => 350,
                'price' => 390.00,
                'calories' => 410,
                'is_vegan' => false,
            ],
            [
                'id' => 4,
                'code' => 'HOT-301',
                'name' => 'Стейк рибай',
                'section' => 'Горячие блюда',
                'weight_g' => 320,
                'price' => 1290.00,
                'calories' => 820,
                'is_vegan' => false,
            ],
            [
                'id' => 5,
                'code' => 'HOT-302',
                'name' => 'Паста карбонара',
                'section' => 'Горячие блюда',
                'weight_g' => 280,
                'price' => 690.00,
                'calories' => 650,
                'is_vegan' => false,
            ],
        ]; // ровно ITEMS = 5 записей
    }

    // GET /catalog?q=...&sort=...
    public function index(Request $request)
    {
        $dishes = collect($this->dishes());
        $search = $request->query('q');

        if ($search) {
            $dishes = $dishes->filter(fn ($d) => mb_stripos($d['name'], $search) !== false);
        }

        $sort = $request->query('sort', 'name');
        if (in_array($sort, ['name', 'price', 'calories'], true)) {
            $dishes = $dishes->sortBy($sort);
        }

        return view('catalog.index', [
            'title' => 'Меню ресторана',
            'dishes' => $dishes,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    // GET /catalog/3
    public function show(int $id)
    {
        $dish = collect($this->dishes())->firstWhere('id', $id);
        abort_if(! $dish, 404);

        return view('catalog.show', ['title' => $dish['name'], 'dish' => $dish]);
    }

    // GET /catalog/code/SAL-101
    public function byCode(string $code)
    {
        $dish = collect($this->dishes())->firstWhere('code', $code);
        abort_if(! $dish, 404);

        return view('catalog.show', ['title' => $dish['name'], 'dish' => $dish]);
    }

    // GET /catalog/stats
    public function stats()
    {
        $dishes = collect($this->dishes());

        return view('catalog.stats', [
            'title' => 'Статистика меню',
            'count' => $dishes->count(),
            'avgPrice' => $dishes->avg('price'),
            'minPrice' => $dishes->min('price'),
            'maxPrice' => $dishes->max('price'),
        ]);
    }

    // GET /catalog/section/Салаты или /catalog/section
    public function bySection(?string $section = null)
    {
        if (! $section) {
            $sections = collect($this->sections())
                ->sortBy('sort_order')
                ->pluck('name')
                ->values();

            return view('catalog.sections', [
                'title' => 'Разделы меню',
                'sections' => $sections,
            ]);
        }

        $dishes = collect($this->dishes())->where('section', $section);

        return view('catalog.index', [
            'title' => "Блюда раздела: {$section}",
            'dishes' => $dishes,
            'search' => null,
            'sort' => 'name',
        ]);
    }
}
```

### `app/Http/Controllers/PageController.php`

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function feedbackForm()
    {
        return view('feedback', ['title' => 'Обратная связь']);
    }

    public function feedbackSend(Request $request)
    {
        $name = $request->input('name', 'Аноним');
        $message = $request->input('message');

        return redirect()
            ->route('feedback.form')
            ->with('status', "Спасибо, {$name}! Сообщение получено: {$message}");
    }
}
```

### `resources/views/layouts/app.blade.php`

```blade
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Без названия' }} — {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand bg-dark navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('catalog.index') }}">{{ config('app.name') }}</a>
            <a class="nav-link text-light" href="{{ route('catalog.section') }}">Разделы меню</a>
            <a class="nav-link text-light" href="{{ route('catalog.stats') }}">Статистика</a>
            <a class="nav-link text-light" href="{{ route('feedback.form') }}">Обратная связь</a>
        </div>
    </nav>
    <main class="container flex-grow-1">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
    <footer class="bg-light border-top py-3 mt-4">
        <div class="container small text-muted">
            {{ config('lab.student') }} ({{ config('lab.group') }}, N = {{ config('lab.number') }})
            · код занятия: <strong>{{ config('lab.code') }}</strong>
            · {{ now()->format('d.m.Y H:i:s') }}
        </div>
    </footer>
</body>

</html>
```

### `resources/views/catalog/index.blade.php`

```blade
@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>

    <form method="GET" action="{{ route('catalog.index') }}" class="row g-2 mb-3">
        <div class="col-auto">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Название блюда...">
        </div>
        <div class="col-auto">
            <select name="sort" class="form-select">
                <option value="name" @selected($sort === 'name')>По названию</option>
                <option value="price" @selected($sort === 'price')>По цене</option>
                <option value="calories" @selected($sort === 'calories')>По калорийности</option>
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-secondary">Найти</button></div>
    </form>

    <table class="table">
        <tr>
            <th>№</th>
            <th>Код</th>
            <th>Название</th>
            <th>Раздел</th>
            <th>Вес, г</th>
            <th>Цена</th>
            <th>Веган</th>
        </tr>
        @forelse ($dishes as $dish)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $dish['code'] }}</td>
                <td>
                    <a href="{{ route('catalog.show', ['id' => $dish['id']]) }}">{{ $dish['name'] }}</a>
                </td>
                <td>
                    <a href="{{ route('catalog.section', ['section' => $dish['section']]) }}">{{ $dish['section'] }}</a>
                </td>
                <td>{{ $dish['weight_g'] }}</td>
                <td>{{ number_format($dish['price'], 2, ',', ' ') }} ₽</td>
                <td>
                    @if ($dish['is_vegan'])
                        <span class="badge bg-success">Веган</span>
                    @else
                        <span class="text-muted">Нет</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-muted">Ничего не найдено.</td>
            </tr>
        @endforelse
    </table>
@endsection
```

### `resources/views/catalog/show.blade.php`

```blade
@extends('layouts.app')

@section('content')
    <h1>{{ $dish['name'] }}</h1>

    <dl class="row">
        <dt class="col-sm-3">Код</dt>
        <dd class="col-sm-9">{{ $dish['code'] }}</dd>

        <dt class="col-sm-3">Раздел меню</dt>
        <dd class="col-sm-9">
            <a href="{{ route('catalog.section', ['section' => $dish['section']]) }}">{{ $dish['section'] }}</a>
        </dd>

        <dt class="col-sm-3">Вес</dt>
        <dd class="col-sm-9">{{ $dish['weight_g'] }} г</dd>

        <dt class="col-sm-3">Цена</dt>
        <dd class="col-sm-9">{{ number_format($dish['price'], 2, ',', ' ') }} ₽</dd>

        <dt class="col-sm-3">Калорийность</dt>
        <dd class="col-sm-9">{{ $dish['calories'] }} ккал</dd>

        <dt class="col-sm-3">Веганское блюдо</dt>
        <dd class="col-sm-9">
            @if ($dish['is_vegan'])
                <span class="badge bg-success">Веган</span>
            @else
                Нет
            @endif
        </dd>
    </dl>

    <a href="{{ route('catalog.index') }}">&larr; К меню</a>
@endsection
```

### `resources/views/feedback.blade.php`

```blade
@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>

    <form method="POST" action="{{ route('feedback.send') }}" class="col-md-6">
        @csrf
        <input type="text" name="name" class="form-control mb-2" placeholder="Имя">
        <textarea name="message" class="form-control mb-2" rows="3" placeholder="Сообщение"></textarea>
        <button class="btn btn-primary">Отправить</button>
    </form>
@endsection
```

### `resources/views/catalog/stats.blade.php`

```blade
@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>

    <dl class="row">
        <dt class="col-sm-4">Количество блюд</dt>
        <dd class="col-sm-8">{{ $count }}</dd>

        <dt class="col-sm-4">Средняя цена</dt>
        <dd class="col-sm-8">{{ number_format($avgPrice, 2, ',', ' ') }} ₽</dd>

        <dt class="col-sm-4">Минимальная цена</dt>
        <dd class="col-sm-8">{{ number_format($minPrice, 2, ',', ' ') }} ₽</dd>

        <dt class="col-sm-4">Максимальная цена</dt>
        <dd class="col-sm-8">{{ number_format($maxPrice, 2, ',', ' ') }} ₽</dd>
    </dl>

    <a href="{{ route('catalog.index') }}">&larr; К меню</a>
@endsection
```

### `resources/views/catalog/sections.blade.php`

```blade
@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>

    <ul class="list-group col-md-6 mb-3">
        @forelse ($sections as $section)
            <li class="list-group-item">
                <a href="{{ route('catalog.section', ['section' => $section]) }}">{{ $section }}</a>
            </li>
        @empty
            <li class="list-group-item text-muted">Разделов нет.</li>
        @endforelse
    </ul>

    <a href="{{ route('catalog.index') }}">&larr; К меню</a>
@endsection
```

### `resources/views/errors/404.blade.php`

```blade
@extends('layouts.app', ['title' => '404 — Страница не найдена'])

@section('content')
    <div class="py-5 text-center">
        <h1 class="display-4">404</h1>
        <p class="lead">Страница не найдена.</p>
        <p>
            Запрошенный путь:
            <code>{{ request()->path() }}</code>
        </p>
        <p class="text-muted">Евполов Владислав, П-24-67б</p>
        <a href="{{ route('catalog.index') }}" class="btn btn-primary">&larr; К меню</a>
    </div>
@endsection
```

---

## 10. Git

История коммитов после упорядочивания:

```text
870a2c1 ЛПР18: тесты каталога
fd6ed25 ЛПР18 ⭐: задания повышенного уровня
2981fdf ЛПР18 п.6: POST-форма обратной связи
1c7f706 ЛПР18 п.5: Blade-шаблоны
5c9fd20 ЛПР18 п.4: контроллер каталога
0c2ac5e ЛПР18 п.3: маршруты с параметрами
7d63004 ЛПР18 п.2: настройки .env и config/lab.php
c6292bc ЛПР18 п.1: установка Laravel
```

Полный вывод `git log --date=iso --stat` сохранён в файле `git-log-lpr18.txt` (в корне репозитория и в папке `report/`).

Результат тестов:

```text
php artisan test
12 passed (40 assertions)
```
