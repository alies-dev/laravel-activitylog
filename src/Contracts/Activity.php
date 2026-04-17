<?php

namespace Spatie\Activitylog\Contracts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @phpstan-require-extends Model
 */
interface Activity
{
    public function subject(): MorphTo;

    public function causer(): MorphTo;

    public function getProperty(string $propertyName, mixed $defaultValue = null): mixed;
}
