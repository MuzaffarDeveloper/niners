<?php
/**
 * Основные параметры WordPress.
 *
 * Скрипт для создания wp-config.php использует этот файл в процессе
 * установки. Необязательно использовать веб-интерфейс, можно
 * скопировать файл в "wp-config.php" и заполнить значения вручную.
 *
 * Этот файл содержит следующие параметры:
 *
 * * Настройки MySQL
 * * Секретные ключи
 * * Префикс таблиц базы данных
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** Параметры MySQL: Эту информацию можно получить у вашего хостинг-провайдера ** //
/** Имя базы данных для WordPress */
define('DB_NAME', 'crobrand_nineweb2db');

/** Имя пользователя MySQL */
define('DB_USER', 'crobrand_niners');

/** Пароль к базе данных MySQL */
define('DB_PASSWORD', '741456muzaffar');

/** Имя сервера MySQL */
define('DB_HOST', 'localhost');

/** Кодировка базы данных для создания таблиц. */
define('DB_CHARSET', 'utf8mb4');

/** Схема сопоставления. Не меняйте, если не уверены. */
define('DB_COLLATE', '');

/**#@+
 * Уникальные ключи и соли для аутентификации.
 *
 * Смените значение каждой константы на уникальную фразу.
 * Можно сгенерировать их с помощью {@link https://api.wordpress.org/secret-key/1.1/salt/ сервиса ключей на WordPress.org}
 * Можно изменить их, чтобы сделать существующие файлы cookies недействительными. Пользователям потребуется авторизоваться снова.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         '1!-HYbFwEQUB.Sc{MfN~v*cL=fWz9uCF/j[BMjE7OEyS^a#Li>Qw_S1V<K;2i?%X');
define('SECURE_AUTH_KEY',  '6<q[n:>;}Mwt~bAM=_!CXqA(LI=N!_;}fj7fUtLWS#g(j+%0!]fa/5]eHZ@vcbI5');
define('LOGGED_IN_KEY',    '3dUK`7o0jnwkr-.o^]Q`|L`6a32m$O2}oC5[4 BQuC-`y<M3S9o=+zqa)xz&j@cP');
define('NONCE_KEY',        'F:L$<d~a_AZU%-6*#0]a8PL_*ADAyTS8GE[#7.Rp*XR[B5nZQ8Lpf[lJgQ8^v#[U');
define('AUTH_SALT',        'IgD%==ZCWQ3&h NyY>=;A:b9s?))=)yaO:7D63*!Lm(ez9).<tD%R8(;*PG9W+pH');
define('SECURE_AUTH_SALT', ';`RcjN)BZJ>LM@rxa2^g$#sTec$TS&au2A.Ph56S-^us4yN1YD4~7~}5=ob:4mP=');
define('LOGGED_IN_SALT',   'P)}#V8_rCONC[W5P^Bv|SV#sqI|_rN%gE- mB)n4^oS@8P9u+Yu(f!Y}b nT6,.A');
define('NONCE_SALT',       '<z{n4^hC09({Nb2BE(pcZFJ|Ej8:a`@S*URj/$I05cz2[s/=_1s|7?B2z 3AkA?M');

/**#@-*/

/**
 * Префикс таблиц в базе данных WordPress.
 *
 * Можно установить несколько сайтов в одну базу данных, если использовать
 * разные префиксы. Пожалуйста, указывайте только цифры, буквы и знак подчеркивания.
 */
$table_prefix  = 'wp_';

/**
 * Для разработчиков: Режим отладки WordPress.
 *
 * Измените это значение на true, чтобы включить отображение уведомлений при разработке.
 * Разработчикам плагинов и тем настоятельно рекомендуется использовать WP_DEBUG
 * в своём рабочем окружении.
 *
 * Информацию о других отладочных константах можно найти в Кодексе.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define('WP_DEBUG', false);

/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Инициализирует переменные WordPress и подключает файлы. */
require_once(ABSPATH . 'wp-settings.php');
