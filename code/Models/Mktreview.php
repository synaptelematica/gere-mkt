<?php

/**
 * ***************************************************************************
 * noolapi - API nool
 * Copyright 2021-2025 - https://synap.com.br
 * ***************************************************************************
 */

namespace Code\Models;

use CoffeeCode\DataLayer\DataLayer;

/**
 * ***************************************************************************
 * Modelo Mktreview
 * ***************************************************************************
 */
class Mktreview extends DataLayer {

    /**
     * Mktreview constructor.
     */
    public function __construct() {
        parent::__construct("mktreviews", []);
    }

}
