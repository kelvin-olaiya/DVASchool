<?php
// servizio LDAP
define("LDAP_server", "server-ip");
define("LDAP_port", 23389);
define("LDAP_user", "username");
define("LDAP_pass", "password");

define("TK_KEY", 'telegram-key');

define("USER_TYPE_DOC", 1);
define("USER_TYPE_ADMIN", 2);
define("USER_TYPE_STUDENT", 3);

// hash bcrypt della password admin: password_hash($pwd, PASSWORD_BCRYPT)
define("ADMIN_PASS", "admin-password-hash");
