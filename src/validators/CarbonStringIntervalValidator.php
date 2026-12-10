<?php
/*
 * Schedule plugin for CraftCMS
 *
 * https://github.com/glue-agency/craft-schedule
 */

namespace GlueAgency\schedule\validators;

use Carbon\CarbonInterval;
use InvalidArgumentException;
use yii\validators\Validator;
use function Tinify\validate;


/**
 * Class CarbonStringIntervalValidator
 *
 * @package GlueAgency\schedule\validators
 * @author Glue Agency <info@glue.be>
 */
class CarbonStringIntervalValidator extends Validator
{
    // Properties
    // =========================================================================

    // Public Methods
    // =========================================================================

    /**
     * @inheritdoc
     */
    public function validateValue($value)
    {
        try {
            if(CarbonInterval::make($value) === null) {
                return ['Not a valid Carbon interval "{value}"', ['value' => $value]];
            }

            return null;
        } catch(InvalidArgumentException $e) {
            // Carbon 2 returns null for a string it can't read, Carbon 3 throws
            // InvalidFormatException; both its exceptions extend InvalidArgumentException.
            return ['Not a valid Carbon interval "{value}"', ['value' => $value]];
        }
    }
}
