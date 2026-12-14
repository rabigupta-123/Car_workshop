<?php
/**
 * Root entry point for cloud/Paas deployments (e.g., Wasmer / Anybuild / Apache root).
 * Forwards visitors directly into the SmartFactory MES application directory.
 */

header('Location: smartfactory/index.php');
exit;
