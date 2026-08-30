# API для фронта

Контракт Laravel API для React-админки и публичного фронта.

База: `/api`. В dev: `fetch('/api/...')`, Vite проксирует на `:8080`.

Auth пока нет. `Content-Type: application/json`. Для 422 лучше `Accept: application/json`.

## Оглавление

- [Общий формат ответа](#общий-формат-ответа)
- [Админка: товары](#админка-товары)
- [Админка: производители](#админка-производители)
- [Публичный каталог](#публичный-каталог)

---

## Общий формат ответа

Успех:

```json
{ "success": true, "data": {} }
```

Иногда есть `message` (строка).

Ошибка сервиса / исключения:

```json
{ "success": false, "errors": { "general": "текст" } }
```

Валидация (422, формат Laravel):

```json
{
  "message": "...",
  "errors": {
    "field": ["текст ошибки"]
  }
}
```

---

## Админка: товары

### Список товаров

`POST /api/admin/products`

#### Запрос

| Поле | Тип | Обязательно | Значения |
|---|---|---|---|
| `category` | string | да | `door` или `fitting` |
| `type` | string | нет | `entrance` или `interior` |

`type` только для дверей. Для `fitting` не передавать.

Входные:

```json
{ "category": "door", "type": "entrance" }
```

Межкомнатные:

```json
{ "category": "door", "type": "interior" }
```

Фурнитура:

```json
{ "category": "fitting" }
```

Все двери без фильтра по типу:

```json
{ "category": "door" }
```

#### Ответ `data`

Массив, `created_at` desc. Связей `door` / `fitting` нет.

```json
{
  "success": true,
  "data": [
    {
      "id": 569,
      "title": "test123",
      "price": 1234,
      "active": 1
    }
  ]
}
```

| Поле | Тип | Комментарий |
|---|---|---|
| `id` | int | |
| `title` | string | |
| `price` | number \| null | |
| `active` | 0 \| 1 | не boolean |

Нет `slug`, `description`, картинок.

---

### Один товар

`POST /api/admin/product`

#### Запрос

| Поле | Тип | Обязательно |
|---|---|---|
| `productId` | int | да, существующий `products.id` |

Не slug. Несуществующий id → 422.

```json
{ "productId": 569 }
```

#### Ответ `data`

Все колонки `products` плюс связи.

```json
{
  "success": true,
  "data": {
    "id": 569,
    "slug": "test123",
    "title": "test123",
    "description": "...",
    "price": 1234,
    "price_per_set": null,
    "category": "door",
    "currency": "...",
    "label": [],
    "active": 1,
    "availability": true,
    "meta_title": null,
    "meta_description": null,
    "manufacturer_id": 1,
    "created_at": "...",
    "updated_at": "...",
    "door": {
      "id": 482,
      "product_id": 569,
      "size": [],
      "glass": "...",
      "type": "interior",
      "function": "Квартира",
      "material": "Экошпон",
      "sound_insulation": true,
      "mirror": false,
      "created_at": "...",
      "updated_at": "..."
    },
    "fitting": null,
    "images": [
      {
        "id": 1,
        "imageable_id": 569,
        "imageable_type": "App\\Models\\Product",
        "image": "path/to/file.webp",
        "door_color": null,
        "fitting_color": null,
        "description_image": null,
        "price": null,
        "price_per_set": null,
        "created_at": "...",
        "updated_at": "..."
      }
    ]
  }
}
```

| Связь | Когда |
|---|---|
| `door` | объект или `null` |
| `fitting` | объект или `null` |
| `images` | массив, может быть `[]` |

`door.size` — массив. `label` — массив строк или `null`.

Create / update / delete товаров в админ-API пока нет.

---

## Админка: производители

Описание будет добавлено.

Роуты (черновик):

- `GET /api/admin/manufacturers?type=door|fitting|general`
- `POST /api/admin/manufacturers`
- `GET /api/admin/manufacturers/{id}`
- `PUT /api/admin/manufacturers/{id}`
- `DELETE /api/admin/manufacturers/{id}`

---

## Публичный каталог

Описание фильтра: [filter-api-v2.md](filter-api-v2.md).

Роуты (черновик):

- `POST /api/filter`
- `POST /api/filter/v2`
- `POST /api/manufacturers`
- `GET /api/ping`
