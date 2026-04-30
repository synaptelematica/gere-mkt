<?php

/**
 * ***************************************************************************
 * noolapi - API nool
 * Copyright 2021-2024 - https://synap.com.br
 * ***************************************************************************
 */

namespace Code\Models;

use CoffeeCode\DataLayer\DataLayer;

/**
 * ***************************************************************************
 * Modelo Mktlink
 * ***************************************************************************
 */
class Mktlink extends DataLayer {

    /**
     * Mktlink constructor.
     */
    public function __construct() {
        parent::__construct("mktlinks", []);
    }

}
