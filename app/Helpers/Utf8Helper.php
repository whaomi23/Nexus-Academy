<?php

namespace App\Helpers;

class Utf8Helper
{
    /**
     * Sanitize a string to ensure it's valid UTF-8
     * Removes or replaces invalid UTF-8 sequences
     *
     * @param mixed $value
     * @return mixed
     */
    public static function sanitize($value)
    {
        if (is_string($value)) {
            // Remove invalid UTF-8 sequences
            $value = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
            
            // If still contains invalid bytes, use iconv with IGNORE flag
            if (!mb_check_encoding($value, 'UTF-8')) {
                $value = @iconv('UTF-8', 'UTF-8//IGNORE', $value);
            }
            
            // Final fallback: remove any remaining invalid bytes using regex
            // Remove control characters and invalid UTF-8 sequences
            $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $value);
            $value = preg_replace('/[\x{FFFE}\x{FFFF}]/u', '', $value);
            
            // Remove any remaining invalid UTF-8 sequences
            $value = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
        } elseif (is_array($value)) {
            $value = array_map([self::class, 'sanitize'], $value);
        } elseif (is_object($value)) {
            if (method_exists($value, 'toArray')) {
                $value = static::sanitize($value->toArray());
            } else {
                // For objects, try to sanitize public properties
                foreach (get_object_vars($value) as $key => $val) {
                    $value->$key = static::sanitize($val);
                }
            }
        }
        
        return $value;
    }

    /**
     * Sanitize exception message for safe JSON encoding
     *
     * @param \Throwable $exception
     * @return string
     */
    public static function sanitizeExceptionMessage(\Throwable $exception): string
    {
        $message = $exception->getMessage();
        return (string) static::sanitize($message);
    }
}
