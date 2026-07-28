# Настройка MailHog, очередей и Horizon в Laravel

В рамках учебного проекта **PW411** требовалось:

1. Установить и настроить **MailHog** для перехвата и просмотра исходящих писем.
2. Изучить фасад **`Mail`** и отправить тестовое письмо.
3. Настроить очередь с драйвером **`database`**.
4. Установить **Laravel Horizon** (для демонстрации) и отправить письмо через очередь с помощью `php artisan queue:work`.

---

## Выполненные задачи

### Установка и запуск MailHog

[MailHog](https://github.com/mailhog/mailhog) — это инструмент для тестирования отправки email в локальной среде. Он перехватывает все письма, отправленные через SMTP, и отображает их в веб-интерфейсе.

- Скачан бинарный файл `MailHog_windows_amd64.exe` с [официального релиза](https://github.com/mailhog/MailHog/releases/v1.0.0).
- Файл переименован в `MailHog.exe` и помещён в `C:\mailhog`.
- Запуск (в PowerShell):
  ```powershell
  cd C:\mailhog
  .\MailHog.exe

---

![](public/screenshot1.png)

![](public/screenshot2.png)