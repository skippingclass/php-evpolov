# Лабораторно-практическая работа № 19

## Работа с базой данных и Eloquent ORM

**Выполнил:** Евполов Владислав  
**Группа:** П-24-67б  
**Дисциплина:** Web-программирование  
**Вариант V = 9:** Ресторан (`MenuSection` — раздел меню, `Dish` — блюдо, `Ingredient` — ингредиент)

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
| SORT (N нечётный) | по основному строковому полю А→Я (`name`) |
| FORMAT = N mod 3 | 0 → C |
| STAT = N mod 4 | 1 → max |
| Код занятия | S7-RNML |
| URL запуска | http://127.0.0.1:8109 |

**Предметная область:** ресторан.

- **Родительская сущность:** `MenuSection` — раздел меню (`name` str(100) unique, `sort_order` int).
- **Основная сущность:** `Dish` — блюдо (`name` str(120) → изменено до `STR_LEN = 127`, `description` text nullable добавлено отдельной миграцией, `weight_g` int, `price` decimal(10,2), `calories` int, `is_vegan` bool).
- **Сущность M:N (⭐):** `Ingredient` — ингредиент (`name` str(100) unique) со связующей таблицей `dish_ingredient`.

**Лист контрольных точек (КТ):**

| КТ | Что показано | Статус |
|---|---|---|
| 19.1 | Список блюд с пагинацией (`PER_PAGE = 4`), сортировкой А→Я, поиском и результатом Наблюдения 4 | Выполнено (скриншоты 01–03) |
| 19.2 | Полный цикл CRUD (добавление, редактирование, удаление), вывод ошибок валидации, файл `git-log-lpr19.txt` | Выполнено (скриншоты 04–08) |

---

## 2. Наблюдения 1–5

### Наблюдение 1. Подключение MySQL и `php artisan db:show`

После настройки `.env` (`DB_CONNECTION=mysql`, `DB_HOST=MySQL-8.4`, `DB_DATABASE=lpr_evpolov`, `APP_FAKER_LOCALE=ru_RU`) и выполнения `php artisan migrate` (с созданием базы `lpr_evpolov`) команда `php artisan db:show` показала:

- **Версия сервера БД:** MySQL **8.4.8** (хост `MySQL-8.4`, порт `3306`).
- **Количество таблиц в БД `lpr_evpolov`:** **9 таблиц** (`cache`, `cache_locks`, `failed_jobs`, `job_batches`, `jobs`, `migrations`, `password_reset_tokens`, `sessions`, `users`).
- **Откуда они взялись:** 8 прикладных служебных таблиц созданы тремя стандартными миграциями Laravel из `database/migrations/0001_01_01_*` (пользователи/сессии, кеш, очереди), а таблица `migrations` создана самим Artisan для учёта применённых миграций.

```text
 MySQL ................................................... 8.4.8
 Connection .............................................. mysql
 Database ................................................ lpr_evpolov
 Host .................................................... MySQL-8.4
 Port .................................................... 3306

 lpr_evpolov / cache ..................................... 16.00 KB
 lpr_evpolov / cache_locks ............................... 16.00 KB
 lpr_evpolov / failed_jobs ............................... 16.00 KB
 lpr_evpolov / job_batches ............................... 16.00 KB
 lpr_evpolov / jobs ...................................... 16.00 KB
 lpr_evpolov / migrations ................................ 16.00 KB
 lpr_evpolov / password_reset_tokens ..................... 16.00 KB
 lpr_evpolov / sessions .................................. 16.00 KB
 lpr_evpolov / users ..................................... 16.00 KB
```

---

### Наблюдение 2. Внешний ключ таблицы `dishes`

Результат `SHOW CREATE TABLE dishes;` (и `php artisan db:table dishes`):

```sql
CREATE TABLE `dishes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `menu_section_id` bigint unsigned NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `weight_g` int unsigned NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `calories` int unsigned NOT NULL,
  `is_vegan` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `dishes_menu_section_id_foreign` (`menu_section_id`),
  CONSTRAINT `dishes_menu_section_id_foreign` FOREIGN KEY (`menu_section_id`)
    REFERENCES `menu_sections` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
```

- **Полное имя ограничения внешнего ключа:** `dishes_menu_section_id_foreign`.
- **Действие при удалении родителя (`ON DELETE`):** `ON DELETE CASCADE` (соответствует параметру `ON_DELETE = cascade` для нечётного `N = 9`).

---

### Наблюдение 3. Сидер, `SEED`, `PARENTS` и удаление родителя

Вывод команд в `php artisan tinker` после `php artisan migrate:fresh --seed`:

```text
> Dish::count();
21

> MenuSection::withCount('dishes')->get()->pluck('dishes_count', 'name');
Array
(
    [Блюда на гриле] => 8
    [Авторские блюда] => 8
    [Детское меню] => 5
)

> MenuSection::first()->delete();
Deleting first section: Блюда на гриле (id=1)

> Dish::count();
13
```

- **Совпадение с параметрами:** создано **21** блюдо (`SEED = 21`) и **3** раздела меню (`PARENTS = 3`), сумма блюд по разделам: `8 + 8 + 5 = 21`.
- **Удаление родителя:** после удаления первого раздела «Блюда на гриле» (в котором было 8 блюд) осталось **13** блюд (`21 − 8 = 13`). Ошибки не возникло, так как для `N = 9` задано `ON_DELETE = cascade` (`cascadeOnDelete()`), и СУБД автоматически удалила все дочерние строки таблицы `dishes`, ссылавшиеся на удалённый раздел.

---

### Наблюдение 4. Проблема N+1 (`PER_PAGE = 4`)

Сравнение числа SQL-запросов в `php artisan tinker` при `PER_PAGE = 4`:

```text
Without with(): 6
 1. select count(*) as `aggregate` from `dishes`
 2. select * from `dishes` limit 4 offset 0
 3. select * from `menu_sections` where `menu_sections`.`id` = ? limit 1
 4. select * from `menu_sections` where `menu_sections`.`id` = ? limit 1
 5. select * from `menu_sections` where `menu_sections`.`id` = ? limit 1
 6. select * from `menu_sections` where `menu_sections`.`id` = ? limit 1

With with(): 3
 1. select count(*) as `aggregate` from `dishes`
 2. select * from `dishes` limit 4 offset 0
 3. select * from `menu_sections` where `menu_sections`.`id` in (1, 2, 3)
```

- **Без `with('menuSection')`:** **6** запросов.
- **С `with('menuSection')`:** **3** запроса.
- **Формула числа запросов без `with()` при пагинации:** $2 + \text{PER\_PAGE}$ (1 запрос `COUNT(*)` для пагинации + 1 запрос выборки страницы блюд + по 1 отдельному запросу к `menu_sections` на каждую из `PER_PAGE` записей). Для `PER_PAGE = 4` получаем $2 + 4 = 6$. С жадной загрузкой `with()` число запросов всегда равно **3**, независимо от размера страницы.

---

### Наблюдение 5. Валидация формы (`DishRequest`)

Отправлена форма с некорректными данными (включая `name` длиной `MIN_LEN − 1 = 1` и подменённый несуществующий `menu_section_id = 9999`):

| Поле | Введённое значение | Сообщение об ошибке | Сработавшее правило |
|---|---|---|---|
| `menu_section_id` | `9999` (подменённый id) | Выбранный раздел меню не существует в базе данных. | `exists:menu_sections,id` |
| `name` | `А` (длина `MIN_LEN − 1 = 1`) | Название блюда должно содержать не менее 2 символов. | `min:2` |
| `weight_g` | `5` | Поле «Вес (г)» должно быть в диапазоне от 10 до 5000. | `between:10,5000` |
| `price` | `-50` | Поле «Цена (₽)» должно быть в диапазоне от 1 до 100000. | `between:1,100000` |
| `calories` | `9999` | Поле «Калорийность (ккал)» должно быть в диапазоне от 0 до 5000. | `between:0,5000` |

**Зачем нужна серверная проверка `exists`, если родитель выбирается из `<select>`?**  
HTML-форма и выпадающий список работают на стороне клиента, поэтому любой пользователь может изменить `value` у `<option>` через DevTools (F12) или отправить произвольный POST-запрос через curl/Postman. Кроме того, выбранный раздел мог быть удалён из базы другим пользователем уже после открытия формы. Без серверного правила `exists:menu_sections,id` запрос дошёл бы до `INSERT` в MySQL и вызвал бы необработанное исключение нарушения внешнего ключа (`SQLSTATE[23000]`), показав пользователю страницу ошибки 500 вместо аккуратного сообщения валидации.

![Форма с ошибками валидации](screenshots/04-dish-create-errors.png)

---

## 3. Журнал ошибок

### Ошибка 1. Дублирование `DB_CONNECTION=sqlite` в `.env` и создание файла `lpr_demo`

- **Проявление:** в файле `lpr-evpo/.env` в строках 13–17 были прописаны параметры MySQL (`DB_HOST=MySQL-8.4`, `DB_DATABASE=lpr_demo`), но ниже в строке 35 осталась активной переменная `DB_CONNECTION=sqlite`. Из-за этого Laravel при запуске миграции воспринял `DB_DATABASE=lpr_demo` как путь к файлу SQLite и создал в корне проекта файл `C:\OSPanel\home\kife-lpr19\lpr-evpo\lpr_demo` (98 КБ) вместо подключения к MySQL.
- **Причина:** при парсинге `.env` последнее объявление переменной перезаписывает предыдущее, поэтому `DB_CONNECTION=sqlite` перекрыл настройки MySQL; кроме того, в `DB_DATABASE` было указано демонстрационное имя `lpr_demo` вместо персонального `lpr_evpolov`.
- **Исправление:** закомментирована строка `# DB_CONNECTION=sqlite`, вверху блока БД явно указано `DB_CONNECTION=mysql` и `DB_DATABASE=lpr_evpolov`, `APP_FAKER_LOCALE=ru_RU`, удалён лишний файл `lpr-evpo/lpr_demo`, выполнены команды `php artisan config:clear` и `php artisan migrate`.

### Ошибка 2. Команда `php` не найдена в стандартной консоли PowerShell

- **Вывод терминала:**
```text
PS C:\OSPanel\home\kife-lpr19> php -v
php : The term 'php' is not recognized as the name of a cmdlet, function, script file, or operable program.
```
- **Причина:** в OSPanel 6 модули PHP изолированы и не добавляются автоматически в глобальный системный `PATH` Windows; исполняемый файл нужной версии находится по пути `C:\OSPanel\modules\PHP-8.4\php.exe`.
- **Исправление:** все команды `artisan` и `phpunit` запускались через `C:\OSPanel\modules\PHP-8.4\php.exe` (версия PHP 8.4.19) из каталога `C:\OSPanel\home\kife-lpr19\lpr-evpo`.

---

## 4. Скриншоты результата

Все скриншоты сделаны на адресе `http://127.0.0.1:8109` (`PORT = 8109`) с отображением в подвале ФИО, группы, номера `N = 9` и кода занятия `S7-RNML`.

### Список блюд с пагинацией (страница 1 и страница 2)

![Список блюд — страница 1](screenshots/01-dishes-list.png)

![Список блюд — страница 2](screenshots/02-dishes-page2.png)

### Фильтрация по логическому полю `is_vegan` (⭐)

![Фильтр только веганские блюда](screenshots/03-dishes-search-filter.png)

### Полный цикл CRUD: добавление, редактирование, удаление

![Сообщение после добавления блюда](screenshots/05-dish-created.png)

![Форма редактирования блюда с ингредиентами M:N](screenshots/06-dish-edit-form.png)

![Сообщение после сохранения изменений](screenshots/07-dish-updated.png)

![Сообщение после удаления блюда](screenshots/08-dish-deleted.png)

### Страница родительской сущности «Разделы меню» (⭐)

![Разделы меню с подсчётом блюд](screenshots/09-menu-sections.png)

---

## 5. Листинги кода

### `database/migrations/2026_12_18_035845_create_menu_sections_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_sections', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_sections');
    }
};
```

### `database/migrations/2026_12_18_035846_create_dishes_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_section_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('name', 120);
            $table->unsignedInteger('weight_g');
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('calories');
            $table->boolean('is_vegan')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dishes');
    }
};
```

### `database/migrations/2026_12_18_035925_add_description_to_dishes_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dishes', function (Blueprint $table) {
            $table->text('description')->nullable()->after('name');
            $table->string('name', 127)->change();
        });
    }

    public function down(): void
    {
        Schema::table('dishes', function (Blueprint $table) {
            $table->dropColumn('description');
            $table->string('name', 120)->change();
        });
    }
};
```

### `database/migrations/2026_12_18_040202_create_ingredients_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};
```

### `database/migrations/2026_12_18_040203_create_dish_ingredient_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dish_ingredient', function (Blueprint $table) {
            $table->foreignId('dish_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ingredient_id')->constrained()->cascadeOnDelete();
            $table->primary(['dish_id', 'ingredient_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dish_ingredient');
    }
};
```

### `app/Models/MenuSection.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuSection extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'sort_order'];

    public function dishes(): HasMany
    {
        return $this->hasMany(Dish::class);
    }
}
```

### `app/Models/Dish.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Dish extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_section_id',
        'name',
        'description',
        'weight_g',
        'price',
        'calories',
        'is_vegan',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_vegan' => 'boolean',
        ];
    }

    public function menuSection(): BelongsTo
    {
        return $this->belongsTo(MenuSection::class);
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class);
    }
}
```

### `app/Models/Ingredient.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ingredient extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function dishes(): BelongsToMany
    {
        return $this->belongsToMany(Dish::class);
    }
}
```

### `database/factories/MenuSectionFactory.php`

```php
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MenuSectionFactory extends Factory
{
    public function definition(): array
    {
        $sections = [
            'Салаты', 'Супы', 'Горячие блюда', 'Холодные закуски',
            'Горячие закуски', 'Паста и ризотто', 'Блюда на гриле',
            'Десерты', 'Выпечка', 'Гарниры', 'Завтраки', 'Напитки',
            'Авторские блюда', 'Постное меню', 'Детское меню',
        ];

        return [
            'name' => fake()->unique()->randomElement($sections),
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }
}
```

### `database/factories/DishFactory.php`

```php
<?php

namespace Database\Factories;

use App\Models\MenuSection;
use Illuminate\Database\Eloquent\Factories\Factory;

class DishFactory extends Factory
{
    public function definition(): array
    {
        $dishes = [
            'Цезарь с курицей', 'Греческий салат', 'Салат с тунцом и авокадо',
            'Тёплый салат с баклажанами', 'Салат Капрезе', 'Борщ с говядиной',
            'Тыквенный крем-суп', 'Том Ям с креветками', 'Грибной суп-пюре',
            'Солянка мясная сборная', 'Стейк из лосося на гриле', 'Паста Карбонара',
            'Ризотто с белыми грибами', 'Бефстроганов с пюре', 'Куриная грудка су-вид',
            'Утиная ножка конфи', 'Рататуй по-провански', 'Овощи гриль с песто',
            'Котлеты из индейки на пару', 'Свиные рёбра BBQ', 'Тирамису классический',
            'Чизкейк Нью-Йорк', 'Яблочный штрудель', 'Панна-котта с манго',
            'Шоколадный фондан', 'Брускетта с томатами', 'Тартар из говядины',
            'Хумус с тёплой питой', 'Жульен с курицей и грибами', 'Фокачча с розмарином',
        ];

        return [
            'menu_section_id' => MenuSection::factory(),
            'name' => fake()->unique()->randomElement($dishes),
            'description' => fake()->optional(0.8)->realText(120),
            'weight_g' => fake()->numberBetween(120, 550),
            'price' => fake()->randomFloat(2, 180, 1890),
            'calories' => fake()->numberBetween(90, 950),
            'is_vegan' => fake()->boolean(30),
        ];
    }
}
```

### `database/seeders/DatabaseSeeder.php`

```php
<?php

namespace Database\Seeders;

use App\Models\Dish;
use App\Models\Ingredient;
use App\Models\MenuSection;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $sections = MenuSection::factory()->count(3)->create(); // PARENTS = 3

        $ingredientNames = [
            'Томаты', 'Пармезан', 'Оливковое масло', 'Чеснок', 'Базилик',
            'Куриное филе', 'Лосось', 'Авокадо', 'Шампиньоны', 'Сливки',
        ];

        $ingredients = collect($ingredientNames)->map(
            fn (string $name) => Ingredient::create(['name' => $name])
        );

        $dishes = Dish::factory()
            ->count(21) // SEED = 21
            ->recycle($sections)
            ->create();

        foreach ($dishes as $dish) {
            $dish->ingredients()->attach(
                $ingredients->random(rand(2, 4))->pluck('id')->all()
            );
        }
    }
}
```

### `app/Http/Requests/DishRequest.php`

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DishRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $dishId = $this->route('dish')?->id;

        return [
            'menu_section_id' => ['required', 'integer', 'exists:menu_sections,id'],
            'name' => [
                'required',
                'string',
                'min:2',   // MIN_LEN = 2
                'max:127', // STR_LEN = 127
                'regex:/^[\p{L}\d\s«»"\'().,-]+$/u',
                Rule::unique('dishes')
                    ->where('menu_section_id', $this->input('menu_section_id'))
                    ->ignore($dishId),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'weight_g' => ['required', 'integer', 'between:10,5000'],
            'price' => ['required', 'numeric', 'between:1,100000'],
            'calories' => ['required', 'integer', 'between:0,5000'],
            'is_vegan' => ['boolean'],
            'ingredients' => ['nullable', 'array'],
            'ingredients.*' => ['integer', 'exists:ingredients,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Поле «:attribute» обязательно для заполнения.',
            'integer' => 'Поле «:attribute» должно быть целым числом.',
            'numeric' => 'Поле «:attribute» должно быть числом.',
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
        $this->merge([
            'is_vegan' => $this->boolean('is_vegan'),
        ]);
    }
}
```

### `app/Http/Controllers/DishController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Http\Requests\DishRequest;
use App\Models\Dish;
use App\Models\Ingredient;
use App\Models\MenuSection;
use Illuminate\Http\Request;

class DishController extends Controller
{
    public function index(Request $request)
    {
        $query = Dish::with(['menuSection', 'ingredients']);

        if ($search = $request->query('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($sectionId = $request->query('menu_section_id')) {
            $query->where('menu_section_id', (int) $sectionId);
        }

        if ($request->filled('is_vegan')) {
            $query->where('is_vegan', (bool) $request->query('is_vegan'));
        }

        $query->orderBy('name'); // SORT: А→Я (N = 9, нечётный)

        return view('dishes.index', [
            'title' => 'Блюда',
            'dishes' => $query->paginate(4)->withQueryString(), // PER_PAGE = 4
            'sections' => MenuSection::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('dishes.form', [
            'title' => 'Новое блюдо',
            'dish' => new Dish(),
            'sections' => MenuSection::orderBy('sort_order')->orderBy('name')->get(),
            'ingredients' => Ingredient::orderBy('name')->get(),
        ]);
    }

    public function store(DishRequest $request)
    {
        $data = $request->validated();
        $ingredientIds = $data['ingredients'] ?? [];
        unset($data['ingredients']);

        $dish = Dish::create($data);
        $dish->ingredients()->sync($ingredientIds);

        return redirect()
            ->route('dishes.index')
            ->with('status', "Добавлено: {$dish->name} (id {$dish->id})");
    }

    public function edit(Dish $dish)
    {
        $dish->load('ingredients');

        return view('dishes.form', [
            'title' => 'Редактирование блюда',
            'dish' => $dish,
            'sections' => MenuSection::orderBy('sort_order')->orderBy('name')->get(),
            'ingredients' => Ingredient::orderBy('name')->get(),
        ]);
    }

    public function update(DishRequest $request, Dish $dish)
    {
        $data = $request->validated();
        $ingredientIds = $data['ingredients'] ?? [];
        unset($data['ingredients']);

        $dish->update($data);
        $dish->ingredients()->sync($ingredientIds);

        return redirect()
            ->route('dishes.index')
            ->with('status', "Изменения сохранены: {$dish->name}");
    }

    public function destroy(Dish $dish)
    {
        $name = $dish->name;
        $dish->delete();

        return redirect()
            ->route('dishes.index')
            ->with('status', "Удалено: {$name}");
    }
}
```

### `app/Http/Controllers/MenuSectionController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\MenuSection;

class MenuSectionController extends Controller
{
    public function index()
    {
        $sections = MenuSection::withCount('dishes')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('menu-sections.index', [
            'title' => 'Разделы меню (БД)',
            'sections' => $sections,
        ]);
    }

    public function destroy(MenuSection $menuSection)
    {
        $name = $menuSection->name;
        $dishesCount = $menuSection->dishes()->count();
        $menuSection->delete(); // ON_DELETE = cascade (N = 9, нечётный)

        return redirect()
            ->route('menu-sections.index')
            ->with('status', "Раздел «{$name}» удалён (каскадно удалено блюд: {$dishesCount}).");
    }
}
```

### `routes/web.php`

```php
<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DishController;
use App\Http\Controllers\MenuSectionController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('catalog.index'));

Route::resource('dishes', DishController::class)->except(['show']);
Route::get('/menu-sections', [MenuSectionController::class, 'index'])->name('menu-sections.index');
Route::delete('/menu-sections/{menuSection}', [MenuSectionController::class, 'destroy'])->name('menu-sections.destroy');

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

### `resources/views/dishes/index.blade.php`

```blade
@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>{{ $title }}</h1>
        <a href="{{ route('dishes.create') }}" class="btn btn-success align-self-center">+ Добавить</a>
    </div>

    <form method="GET" class="row g-2 mb-3 align-items-center">
        <div class="col-auto">
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Поиск по названию...">
        </div>
        <div class="col-auto">
            <select name="menu_section_id" class="form-select">
                <option value="">Все разделы меню</option>
                @foreach ($sections as $section)
                    <option value="{{ $section->id }}" @selected(request('menu_section_id') == $section->id)>
                        {{ $section->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <select name="is_vegan" class="form-select">
                <option value="">Все блюда</option>
                <option value="1" @selected(request('is_vegan') === '1')>Только веганские</option>
                <option value="0" @selected(request('is_vegan') === '0')>Не веганские</option>
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-secondary">Применить</button>
        </div>
        @if (request()->hasAny(['q', 'menu_section_id', 'is_vegan']))
            <div class="col-auto">
                <a href="{{ route('dishes.index') }}" class="btn btn-outline-secondary">Сбросить</a>
            </div>
        @endif
    </form>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Название</th>
                <th>Раздел меню</th>
                <th>Ингредиенты</th>
                <th>Вес</th>
                <th>Калории</th>
                <th>Цена</th>
                <th>Веган</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dishes as $dish)
                <tr>
                    <td>{{ $dish->id }}</td>
                    <td>{{ $dish->name }}</td>
                    <td>{{ $dish->menuSection->name }}</td>
                    <td>
                        @forelse ($dish->ingredients as $ingredient)
                            <span class="badge bg-info text-dark">{{ $ingredient->name }}</span>
                        @empty
                            <span class="text-muted small">—</span>
                        @endforelse
                    </td>
                    <td>{{ $dish->weight_g }} г</td>
                    <td>{{ $dish->calories }} ккал</td>
                    <td>{{ number_format((float) $dish->price, 2, ',', ' ') }} ₽</td>
                    <td>
                        @if ($dish->is_vegan)
                            <span class="badge bg-success">Да</span>
                        @else
                            <span class="badge bg-secondary">Нет</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('dishes.edit', $dish) }}" class="btn btn-sm btn-outline-primary">Изменить</a>
                        <form method="POST" action="{{ route('dishes.destroy', $dish) }}" class="d-inline"
                              onsubmit="return confirm('Удалить запись?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-muted text-center">Записей не найдено.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $dishes->links() }}
@endsection
```

### `resources/views/dishes/form.blade.php`

```blade
@extends('layouts.app')

@section('content')
    <h1 class="mb-3">{{ $title }}</h1>

    <form method="POST" class="col-lg-8"
          action="{{ $dish->exists ? route('dishes.update', $dish) : route('dishes.store') }}">
        @csrf
        @if ($dish->exists)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label class="form-label" for="menu_section_id">Раздел меню</label>
            <select id="menu_section_id" name="menu_section_id"
                    class="form-select @error('menu_section_id') is-invalid @enderror">
                @foreach ($sections as $section)
                    <option value="{{ $section->id }}"
                        @selected(old('menu_section_id', $dish->menu_section_id) == $section->id)>
                        {{ $section->name }}
                    </option>
                @endforeach
            </select>
            @error('menu_section_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="name">Название блюда</label>
            <input id="name" type="text" name="name" value="{{ old('name', $dish->name) }}"
                   class="form-control @error('name') is-invalid @enderror">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="description">Описание</label>
            <textarea id="description" name="description" rows="3"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $dish->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label" for="weight_g">Вес (г)</label>
                <input id="weight_g" type="number" name="weight_g" value="{{ old('weight_g', $dish->weight_g) }}"
                       class="form-control @error('weight_g') is-invalid @enderror">
                @error('weight_g')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label" for="price">Цена (₽)</label>
                <input id="price" type="number" step="0.01" name="price" value="{{ old('price', $dish->price) }}"
                       class="form-control @error('price') is-invalid @enderror">
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label" for="calories">Калорийность (ккал)</label>
                <input id="calories" type="number" name="calories" value="{{ old('calories', $dish->calories) }}"
                       class="form-control @error('calories') is-invalid @enderror">
                @error('calories')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-check mb-3">
            <input id="is_vegan" type="checkbox" name="is_vegan" value="1" class="form-check-input"
                   @checked(old('is_vegan', $dish->is_vegan))>
            <label class="form-check-label" for="is_vegan">Веганское блюдо</label>
        </div>

        @php
            $selectedIngredients = old('ingredients', $dish->exists ? $dish->ingredients->pluck('id')->all() : []);
        @endphp
        <div class="mb-3">
            <label class="form-label d-block">Ингредиенты (M:N)</label>
            <div class="d-flex flex-wrap gap-3">
                @foreach ($ingredients as $ingredient)
                    <div class="form-check">
                        <input id="ing-{{ $ingredient->id }}" type="checkbox" name="ingredients[]"
                               value="{{ $ingredient->id }}" class="form-check-input"
                               @checked(in_array($ingredient->id, $selectedIngredients))>
                        <label class="form-check-label" for="ing-{{ $ingredient->id }}">{{ $ingredient->name }}</label>
                    </div>
                @endforeach
            </div>
            @error('ingredients')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary">Сохранить</button>
            <a href="{{ route('dishes.index') }}" class="btn btn-outline-secondary">Отмена</a>
        </div>
    </form>
@endsection
```

### `resources/views/menu-sections/index.blade.php`

```blade
@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>{{ $title }}</h1>
        <a href="{{ route('dishes.index') }}" class="btn btn-outline-secondary align-self-center">&larr; К блюдам</a>
    </div>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Название раздела</th>
                <th>Порядок сортировки</th>
                <th>Количество блюд</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sections as $section)
                <tr>
                    <td>{{ $section->id }}</td>
                    <td>
                        <a href="{{ route('dishes.index', ['menu_section_id' => $section->id]) }}">
                            {{ $section->name }}
                        </a>
                    </td>
                    <td>{{ $section->sort_order }}</td>
                    <td><span class="badge bg-primary">{{ $section->dishes_count }}</span></td>
                    <td class="text-end">
                        <form method="POST" action="{{ route('menu-sections.destroy', $section) }}" class="d-inline"
                              onsubmit="return confirm('Внимание! Вместе с разделом «{{ $section->name }}» будут каскадно удалены связанные блюда ({{ $section->dishes_count }} шт.). Продолжить?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Удалить раздел</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-muted text-center">Разделов нет.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
```

---

## 6. Ответы на контрольные вопросы

1. **Что хранится в таблице `migrations`? Что такое `batch` и что делает `php artisan migrate:rollback`?**  
   В таблице `migrations` хранятся имена файлов уже выполненных миграций (`migration`) и номер пакета запуска (`batch`). Поле `batch` — это порядковый номер запуска `php artisan migrate`: все миграции, применённые за один вызов команды, получают одинаковый номер `batch`. Команда `php artisan migrate:rollback` находит максимальный `batch` и вызывает метод `down()` для всех миграций этого последнего пакета в обратном порядке, удаляя их записи из таблицы `migrations`.

2. **Почему нельзя изменять уже выполненную миграцию?**  
   Laravel ориентируется на таблицу `migrations`: если файл миграции уже отмечен как выполненный, повторный `php artisan migrate` его проигнорирует. На серверах других разработчиков или в продакшене структура БД разойдётся с кодом, а при попытке переприменить изменения придётся уничтожать данные (`migrate:fresh`). Поэтому любые правки структуры оформляют новой миграцией (как `add_description_to_dishes_table`).

3. **От чего защищает `$fillable`? Приведите пример для вашей модели.**  
   Свойство `$fillable` защищает от уязвимости массового присваивания (Mass Assignment), когда злоумышленник передаёт в запросе лишние поля (например, `id`, `is_admin`, `created_at`) и пытается записать их через `Model::create(...)` или `$model->update(...)`. В модели `Dish` разрешены только поля `['menu_section_id', 'name', 'description', 'weight_g', 'price', 'calories', 'is_vegan']` — любые другие ключи будут проигнорированы.

4. **Как Laravel по маршруту `/dishes/{dish}/edit` находит запись в БД? Что будет, если записи нет?**  
   Используется неявная привязка модели маршрута (Implicit Route Model Binding): поскольку имя параметра `{dish}` совпадает с именем аргумента метода `edit(Dish $dish)` и указан тип `Dish`, Laravel автоматически выполняет `Dish::findOrFail($id)`. Если записи с таким `id` в таблице `dishes` нет, фреймворк выбрасывает `ModelNotFoundException` и возвращает HTTP-ответ **404 Not Found**.

5. **Чем `$request->all()` отличается от `$request->validated()`?**  
   `$request->all()` возвращает все входные данные запроса без фильтрации (включая `_token`, `_method` и любые лишние поля, подставленные клиентом). `$request->validated()` возвращает только те поля, которые описаны в методе `rules()` класса `FormRequest` и успешно прошли валидацию.

6. **Что делает `Rule::unique(...)->ignore($id)` и что будет при редактировании без `ignore`?**  
   `->ignore($id)` исключает текущую редактируемую запись (с первичным ключом `$id`) из проверки уникальности. Без `ignore($dishId)` при сохранении отредактированного блюда без изменения его названия (например, при изменении только цены) правило `unique` найдёт эту же запись в таблице `dishes` и выдаст ошибку «В этом разделе меню уже есть блюдо с таким названием».

7. **Чем `restrictOnDelete()` отличается от `cascadeOnDelete()`? Какой вариант подходит для вашей предметной области по смыслу?**  
   `restrictOnDelete()` запрещает удалять родительскую запись в БД, пока на неё ссылается хотя бы одна дочерняя запись (СУБД выбрасывает ошибку нарушения внешнего ключа). `cascadeOnDelete()` автоматически удаляет все связанные дочерние записи при удалении родителя. Для предметной области «Ресторан» (`MenuSection` → `Dish`) на практике безопаснее `restrictOnDelete()`, чтобы случайное удаление раздела меню не уничтожило все карточки блюд с рецептами и ценами; в рамках данной ЛПР реализовано `cascadeOnDelete()` согласно персональному параметру `ON_DELETE = cascade` (`N = 9`) с явным предупреждением о количестве удаляемых блюд.

---

## 7. Git и тестирование

История коммитов ЛПР № 19:

```text
1f1fcf8 ЛПР19 ⭐: задания повышенного уровня
6f3e3e9 ЛПР19 п.6: CRUD
27b4d3f ЛПР19 п.5: формы и валидация
b141185 ЛПР19 п.4: список
aedb1ea ЛПР19 п.3: изменение таблицы, фабрики, сидер
414cc8a ЛПР19 п.2: миграции и модели
```

Полный вывод `git log --date=iso --stat` сохранён в файле `git-log-lpr19.txt` (в корне репозитория и в папке `report19/`).

Результат автоматических тестов (`php artisan test`):

```text
20 passed (82 assertions)
```
