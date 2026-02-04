<?php
/* phpMyAdmin custom user config
 * This file disables the 'session.cookie_secure' requirement so phpMyAdmin
 * can set session cookies when accessed over plain HTTP (useful for local
 * or internal networks). Only use this when you cannot enable HTTPS. See
 * recommendations below to secure production environments.
 */

/* Allow cookies over HTTP (not secure). If you can, enable HTTPS and remove this. */
@ini_set('session.cookie_secure', '0');

/* Optional: increase cookie path and lifetime if needed
@ini_set('session.cookie_httponly', '1');
@ini_set('session.gc_maxlifetime', '1440');
*/

/* You can also set Blowfish secret if not set elsewhere:
$cfg['blowfish_secret'] = 'change_this_to_a_random_secret_32_chars';
*/

?>
