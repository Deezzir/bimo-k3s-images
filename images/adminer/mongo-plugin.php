<?php

require_once __DIR__ . '/../plugins/drivers/mongo.php';

// The driver registers itself, but the container's loader expects an object.
return new stdClass();
