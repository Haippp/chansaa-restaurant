<?php
require_once('../vendor/autoload.php');

ORM::configure('mysql:host=localhost;dbname=chansaa_restaurant');
ORM::configure('username', 'root');
ORM::configure('password', '');

ORM::configure('logging', true);
