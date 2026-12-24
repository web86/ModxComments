<?php
$_lang['modxcomments']='Комментарии';
$_lang['modxcomments.resource']='Ресурс';
$_lang['modxcomments.author']='Автор';
$_lang['modxcomments.email']='Email';
$_lang['modxcomments.comment']='Комментарий';
$_lang['modxcomments.status']='Статус';
$_lang['modxcomments.createdon']='Создан';
$_lang['modxcomments.search']='Поиск комментариев…';
$_lang['modxcomments.clear']='Сбросить';
$_lang['modxcomments.all']='Все';
$_lang['modxcomments.published']='Опубликованные';
$_lang['modxcomments.pending']='На модерации';
$_lang['modxcomments.spam']='Спам';
$_lang['modxcomments.publish']='Опубликовать';
$_lang['modxcomments.mark_pending']='Отправить на модерацию';
$_lang['modxcomments.mark_spam']='Пометить как спам';
$_lang['modxcomments.delete']='Удалить';
$_lang['modxcomments.delete_confirm']='Удалить комментарий? Ответы в ветке сохранятся.';
$_lang['modxcomments.status_updated']='Статус комментария обновлён.';
$_lang['modxcomments.deleted']='Комментарий удалён.';
$_lang['modxcomments.hard_delete']='Удалить полностью';
$_lang['modxcomments.hard_delete_confirm']='Удалить комментарий без возможности восстановления? Все ответы на него и связанные голоса тоже будут удалены.';
$_lang['modxcomments.hard_deleted']='Комментарий и его ответы полностью удалены.';
$_lang['modxcomments.actions']='Действия';

$_lang['area_modxcomments']='ModxComments';

$_lang['setting_modxcomments.allow_guests']='Разрешить комментарии гостей';
$_lang['setting_modxcomments.allow_guests_desc']='Если включено, неавторизованные посетители могут оставлять комментарии. Для гостя обязательны имя и email.';

$_lang['setting_modxcomments.max_depth']='Максимальная глубина ветки';
$_lang['setting_modxcomments.max_depth_desc']='Максимальная вложенность ответов. Корневой комментарий имеет глубину 0. По умолчанию: 5.';

$_lang['setting_modxcomments.max_length']='Максимальная длина комментария';
$_lang['setting_modxcomments.max_length_desc']='Максимальное количество символов в одном комментарии. По умолчанию: 5000.';

$_lang['setting_modxcomments.edit_time']='Время на редактирование/удаление';
$_lang['setting_modxcomments.edit_time_desc']='Количество секунд после публикации, в течение которых автор может изменить или удалить свой комментарий. Авторизованный пользователь определяется по user ID, гость — по безопасному ownership cookie/hash. 900 секунд = 15 минут.';

$_lang['setting_modxcomments.rate_limit_count']='Лимит комментариев';
$_lang['setting_modxcomments.rate_limit_count_desc']='Максимальное количество комментариев с одного хешированного IP за заданное окно времени. По умолчанию: 5.';

$_lang['setting_modxcomments.rate_limit_window']='Окно ограничения частоты';
$_lang['setting_modxcomments.rate_limit_window_desc']='Период ограничения частоты в секундах. По умолчанию: 60.';

$_lang['setting_modxcomments.guest_status']='Статус нового комментария гостя';
$_lang['setting_modxcomments.guest_status_desc']='Статус, который получает новый гостевой комментарий. "published" — публиковать сразу, "pending" — отправлять на модерацию.';

$_lang['setting_modxcomments.user_status']='Статус комментария авторизованного пользователя';
$_lang['setting_modxcomments.user_status_desc']='Статус нового комментария авторизованного MODX web-пользователя. Используйте "published" или "pending".';

$_lang['setting_modxcomments.captcha_enabled']='Включить CAPTCHA';
$_lang['setting_modxcomments.captcha_enabled_desc']='Включает защиту формы комментариев выбранным CAPTCHA-провайдером.';
$_lang['setting_modxcomments.captcha_provider']='CAPTCHA-провайдер';
$_lang['setting_modxcomments.captcha_provider_desc']='Провайдер CAPTCHA: none, turnstile, hcaptcha, recaptcha или yandex.';
$_lang['setting_modxcomments.captcha_guests_only']='CAPTCHA только для гостей';
$_lang['setting_modxcomments.captcha_guests_only_desc']='Если включено, CAPTCHA требуется только неавторизованным посетителям.';

$_lang['setting_modxcomments.hcaptcha_site_key']='hCaptcha site key';
$_lang['setting_modxcomments.hcaptcha_site_key_desc']='Публичный site key hCaptcha.';
$_lang['setting_modxcomments.hcaptcha_secret_key']='hCaptcha secret key';
$_lang['setting_modxcomments.hcaptcha_secret_key_desc']='Секретный ключ hCaptcha для серверной проверки.';

$_lang['setting_modxcomments.recaptcha_version']='Google reCAPTCHA версия';
$_lang['setting_modxcomments.recaptcha_version_desc']='Используйте v2 для видимого checkbox-виджета или v3 для невидимой score-проверки.';
$_lang['setting_modxcomments.recaptcha_site_key']='Google reCAPTCHA site key';
$_lang['setting_modxcomments.recaptcha_site_key_desc']='Публичный site key Google reCAPTCHA.';
$_lang['setting_modxcomments.recaptcha_secret_key']='Google reCAPTCHA secret key';
$_lang['setting_modxcomments.recaptcha_secret_key_desc']='Секретный ключ Google reCAPTCHA для серверной проверки.';
$_lang['setting_modxcomments.recaptcha_min_score']='Минимальный score reCAPTCHA v3';
$_lang['setting_modxcomments.recaptcha_min_score_desc']='Минимальный допустимый score для reCAPTCHA v3 от 0 до 1. По умолчанию: 0.5.';

$_lang['setting_modxcomments.yandex_client_key']='Yandex SmartCaptcha client key';
$_lang['setting_modxcomments.yandex_client_key_desc']='Ключ клиентской части Yandex SmartCaptcha.';
$_lang['setting_modxcomments.yandex_server_key']='Yandex SmartCaptcha server key';
$_lang['setting_modxcomments.yandex_server_key_desc']='Серверный ключ Yandex SmartCaptcha для проверки токена.';

$_lang['setting_modxcomments.turnstile_enabled']='Включить Cloudflare Turnstile';
$_lang['setting_modxcomments.turnstile_enabled_desc']='Включает проверку Cloudflare Turnstile при отправке комментариев. Также необходимо указать site key и secret key.';

$_lang['setting_modxcomments.turnstile_site_key']='Turnstile site key';
$_lang['setting_modxcomments.turnstile_site_key_desc']='Публичный ключ Cloudflare Turnstile, который используется frontend-виджетом.';

$_lang['setting_modxcomments.turnstile_secret_key']='Turnstile secret key';
$_lang['setting_modxcomments.turnstile_secret_key_desc']='Секретный ключ Cloudflare Turnstile для серверной проверки. Не должен попадать во frontend.';

$_lang['setting_modxcomments.turnstile_guests_only']='Turnstile только для гостей';
$_lang['setting_modxcomments.turnstile_guests_only_desc']='Если включено, Turnstile требуется только гостям. Авторизованные MODX web-пользователи отправляют комментарии без CAPTCHA.';


$_lang['setting_modxcomments.notify_admin']='Уведомлять администратора';
$_lang['setting_modxcomments.notify_admin_desc']='Если включено, отправляет email администратору о каждом новом комментарии, включая комментарии со статусом pending. Используются штатные настройки почты/SMTP MODX.';

$_lang['setting_modxcomments.notify_admin_email']='Email администратора для уведомлений';
$_lang['setting_modxcomments.notify_admin_email_desc']='Адрес, на который отправляются уведомления о новых комментариях. Если оставить пустым, используется системная настройка MODX "emailsender".';

$_lang['setting_modxcomments.notify_replies']='Уведомлять авторов об ответах';
$_lang['setting_modxcomments.notify_replies_desc']='Если включено, автор родительского комментария получает email, когда ответ становится опубликованным. Ответы pending не отправляются по почте до публикации модератором.';


$_lang['modxcomments.admin']='Админ';
$_lang['modxcomments.admin_reply']='Ответ администратора';
$_lang['modxcomments.reply_to']='Ответ ·';
$_lang['modxcomments.thread_root']='Начало ветки';


$_lang['setting_modxcomments.threads_per_page']='Корневых веток на странице';
$_lang['setting_modxcomments.threads_per_page_desc']='Количество корневых веток комментариев на одной странице фронтенда. Ответы выбранных веток загружаются целиком, поэтому дерево ответов не разрезается между страницами. По умолчанию: 20.';

$_lang['setting_modxcomments.resource_signing_key']='Ключ подписи ресурсов';
$_lang['setting_modxcomments.resource_signing_key_desc']='Секретный HMAC-ключ, связывающий публичный API комментариев с ресурсами, где выведен сниппет ModxComments. Генерируется автоматически при установке. Не публикуйте и не меняйте без необходимости.';

$_lang['area_modxcomments_templates']='Чанки оформления и писем';
$_lang['area_modxcomments_internal']='Служебные данные';
$_lang['setting_modxcomments.installed_elements']='Установленные элементы';
$_lang['setting_modxcomments.installed_elements_desc']='Служебные данные для обновления и удаления штатных чанков. Не изменяйте это поле.';
$_lang['setting_modxcomments.tpl_shell']='Общий вид и список комментариев';
$_lang['setting_modxcomments.tpl_shell_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsShell, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsShell.';
$_lang['setting_modxcomments.tpl_form']='Форма комментария';
$_lang['setting_modxcomments.tpl_form_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsForm, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsForm.';
$_lang['setting_modxcomments.tpl_toolbar']='Панель ссылок и эмодзи';
$_lang['setting_modxcomments.tpl_toolbar_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsToolbar, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsToolbar.';
$_lang['setting_modxcomments.tpl_emoji']='Кнопка эмодзи';
$_lang['setting_modxcomments.tpl_emoji_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsEmoji, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsEmoji.';
$_lang['setting_modxcomments.tpl_notice']='Предложение войти на сайт';
$_lang['setting_modxcomments.tpl_notice_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsNotice, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsNotice.';
$_lang['setting_modxcomments.tpl_empty']='Пустой список';
$_lang['setting_modxcomments.tpl_empty_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsEmpty, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsEmpty.';
$_lang['setting_modxcomments.tpl_comment']='Карточка комментария';
$_lang['setting_modxcomments.tpl_comment_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsComment, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsComment.';
$_lang['setting_modxcomments.tpl_header']='Автор и заголовок комментария';
$_lang['setting_modxcomments.tpl_header_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsHeader, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsHeader.';
$_lang['setting_modxcomments.tpl_time']='Дата и время';
$_lang['setting_modxcomments.tpl_time_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsTime, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsTime.';
$_lang['setting_modxcomments.tpl_quote']='Цитата в ответе';
$_lang['setting_modxcomments.tpl_quote_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsQuote, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsQuote.';
$_lang['setting_modxcomments.tpl_footer']='Действия и голосование';
$_lang['setting_modxcomments.tpl_footer_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsFooter, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsFooter.';
$_lang['setting_modxcomments.tpl_edit']='Редактирование комментария';
$_lang['setting_modxcomments.tpl_edit_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsEdit, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsEdit.';
$_lang['setting_modxcomments.tpl_delete']='Подтверждение удаления';
$_lang['setting_modxcomments.tpl_delete_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsDelete, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsDelete.';
$_lang['setting_modxcomments.tpl_deleted']='Удалённый комментарий';
$_lang['setting_modxcomments.tpl_deleted_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsDeleted, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsDeleted.';
$_lang['setting_modxcomments.tpl_pagination']='Пагинация';
$_lang['setting_modxcomments.tpl_pagination_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsPagination, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsPagination.';
$_lang['setting_modxcomments.tpl_email_admin_subject']='Тема письма администратору';
$_lang['setting_modxcomments.tpl_email_admin_subject_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsEmailAdminSubject, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsEmailAdminSubject.';
$_lang['setting_modxcomments.tpl_email_admin_body']='Письмо администратору';
$_lang['setting_modxcomments.tpl_email_admin_body_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsEmailAdminBody, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsEmailAdminBody.';
$_lang['setting_modxcomments.tpl_email_reply_subject']='Тема письма об ответе';
$_lang['setting_modxcomments.tpl_email_reply_subject_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsEmailReplySubject, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsEmailReplySubject.';
$_lang['setting_modxcomments.tpl_email_reply_body']='Письмо об ответе';
$_lang['setting_modxcomments.tpl_email_reply_body_desc']='Имя чанка без тегов MODX. Для своей вёрстки сделайте копию ModxCommentsEmailReplyBody, укажите её имя и очистите кэш. По умолчанию используется ModxCommentsEmailReplyBody.';

// Moderation workspace
$_lang['modxcomments.manager_markup_error']='Не удалось загрузить разметку ModxComments. Проверьте установку пакета и файл elements/templates/home.tpl.';
$_lang['modxcomments.resource_comments']='Комментарии к ресурсу';
$_lang['modxcomments.find']='Поиск по имени, email, тексту';
$_lang['modxcomments.date_locale']='ru';
$_lang['modxcomments.published_one']='Опубликован';
$_lang['modxcomments.deleted_one']='Удалён';
$_lang['modxcomments.today']='Сегодня';
$_lang['modxcomments.yesterday']='Вчера';
$_lang['modxcomments.thread']='Обсуждение';
$_lang['modxcomments.open_thread']='Открыть обсуждение';
$_lang['modxcomments.message_resource']='Комментарий и ресурс';
$_lang['modxcomments.open_site']='Открыть на сайте';
$_lang['modxcomments.edit_resource']='Открыть ресурс в MODX';
$_lang['modxcomments.copy_link']='Скопировать ссылку';
$_lang['modxcomments.copy_email']='Скопировать email';
$_lang['modxcomments.copied']='Скопировано';
$_lang['modxcomments.copy_failed']='Не удалось скопировать';
$_lang['modxcomments.close']='Закрыть';
$_lang['modxcomments.cancel']='Отмена';
$_lang['modxcomments.refresh']='Обновить';
$_lang['modxcomments.compact']='Компактный вид';
$_lang['modxcomments.regular']='Обычный вид';
$_lang['modxcomments.select_page']='Выбрать всё на странице';
$_lang['modxcomments.select']='Выбрать комментарий';
$_lang['modxcomments.selected']='Выбрано';
$_lang['modxcomments.updated_count']='Изменено';
$_lang['modxcomments.clear_selection']='Снять выделение';
$_lang['modxcomments.first']='Первая страница';
$_lang['modxcomments.prev']='Предыдущая страница';
$_lang['modxcomments.next']='Следующая страница';
$_lang['modxcomments.last']='Последняя страница';
$_lang['modxcomments.per_page']='На странице';
$_lang['modxcomments.of']='из';
$_lang['modxcomments.empty']='Нет комментариев';
$_lang['modxcomments.no_match']='Ничего не найдено';
$_lang['modxcomments.reviewed']='Все комментарии проверены';
$_lang['modxcomments.reset_filters']='Сбросить фильтры';
$_lang['modxcomments.loading']='Загрузка…';
$_lang['modxcomments.retry']='Повторить';
$_lang['modxcomments.edited']='Изменён';
$_lang['modxcomments.reply']='Ответить';
$_lang['modxcomments.reply_text']='Текст ответа';
$_lang['modxcomments.reply_publish']='Опубликовать ответ';
$_lang['modxcomments.reply_sent']='Ответ опубликован';
$_lang['modxcomments.reply_limit']='Достигнута максимальная глубина ответов';
$_lang['modxcomments.votes_up']='За';
$_lang['modxcomments.votes_down']='Против';
$_lang['modxcomments.soft_confirm']='Текст выбранных комментариев будет удалён без возможности восстановления. Ответы останутся в обсуждении.';
$_lang['modxcomments.hard_confirm']='Будут безвозвратно удалены выбранные комментарии, все вложенные ответы и связанные голоса.';
$_lang['modxcomments.affected']='Всего комментариев с учётом ответов';
$_lang['modxcomments.acknowledge']='Подтверждаю удаление веток без возможности восстановления';
$_lang['modxcomments.selection_changed']='Состав ветки изменился. Проверьте её ещё раз.';
$_lang['modxcomments.confirm_bulk']='Применить действие ко всем выбранным комментариям?';
$_lang['modxcomments.access_denied']='Нет доступа. Обновите страницу и проверьте авторизацию.';
$_lang['modxcomments.failed']='Не удалось выполнить действие. Проверьте данные и повторите попытку.';
$_lang['modxcomments.comment_not_found']='Комментарий больше недоступен';
$_lang['modxcomments.resource_not_found']='Ресурс недоступен для публикации';
$_lang['modxcomments.parent_not_found']='Ответить можно только на опубликованный комментарий';
$_lang['modxcomments.content_required']='Введите текст комментария';
$_lang['modxcomments.content_too_long']='Слишком длинный комментарий';
$_lang['modxcomments.rate_limit_exceeded']='Слишком много ответов. Попробуйте позже.';
$_lang['modxcomments.comment_create_cancelled']='Публикация отменена плагином сайта';
$_lang['modxcomments.max_depth_reached']='Достигнута максимальная глубина ответов';
$_lang['modxcomments.deleted_tab']='Удалённые';
