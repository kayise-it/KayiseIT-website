<?php

namespace App\MediaDownsizer;

use RuntimeException;

/**
 * The upload could not be turned into a web-safe image. Nothing was stored.
 * The message is safe to show to staff.
 */
class ImageDownsizeException extends RuntimeException
{
}
