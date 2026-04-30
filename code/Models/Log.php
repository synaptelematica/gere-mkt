<?php
/**
 * ***************************************************************************
 * Gere - Gerenciamento Integrado online
 * Copyright 2020-2020 - https://synap.com.br
 * ***************************************************************************
 */

namespace Code\Models;

use CoffeeCode\DataLayer\DataLayer;

/**
 * ***************************************************************************
 * Modelo do log de rastreamento de ações realizadas em DB
 * ***************************************************************************
 */
class Log extends DataLayer {

     /**
     * Log constructor.
     */
    public function __construct() {
        parent::__construct("logs", []);
    }
}
