# Drupal Custom Module Project

## Описание

Кастомный модуль Drupal `my_first_module`, который реализует базовые задачи:

- страница `/my-first-page`
- форма с выводом результата `/my-form`
- кастомный блок `CurrentRouteBlock`
- сервис для работы с сущностями `CurrentRouteBlock`

---

## Установка проекта

### 1. Установка Drupal через Composer

composer create-project drupal/recommended-project my-drupal-site

### 2. Переход в проект

cd my-drupal-site

### 3. Установка зависимостей

composer install

### 4. Установка Drush

composer require drush/drush

### 5. Запуск локального сервера

я подготовила докер файл, из папки модуля вынести в корень друпала файл докер композ и папку докер

---

## Установка модуля

Скопировать модуль:

web/modules/custom/my_first_module

Включить модуль:

vendor/bin/drush en my_first_module -y
vendor/bin/ cr

или через админку:

/admin/modules

---

## Реализованные функции

### 1. Страница `/my-first-page`

Выводит:

- Hello, Drupal!
- текущую дату и время
- для теста данные сервиса с нодой 1(достаточно создать страницу)

Формат:

24.08.2022 14:22

Кэширование отключено (max-age = 0)

---

### 2. Форма

Маршрут:

/my-form

Содержит:

- текстовое поле
- кнопку "Отправить"

После отправки:

Результат: введенный текст

(опционально AJAX)

---

### 3. Кастомный блок

Выводит:

Поточний route: entity.node.canonical

Особенности:

- использует current route service
- учитывает cache contexts

---

### 4. Сервис

Сервис:

my_first_module.entity_info

Метод:

getEntityInfo(entity_type, entity_id)

Возвращает базовую информацию о сущности.

---

## Структура модуля

## Структура модуля

```plaintext
my_first_module/
├── src/
│   ├── Controller/
│   ├── Form/
│   ├── Plugin/Block/
│   └── Service/
├── my_first_module.routing.yml
├── my_first_module.services.yml
├── my_first_module.info.yml
└── README.md
```
