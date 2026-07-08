<?php
require_once 'config/db.php';
require_once 'includes/auth.php';
require_login();
redirect_to_dashboard();
