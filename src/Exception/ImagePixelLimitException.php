<?php
declare(strict_types=1);
/*
 * This file is part of the CitOmni framework.
 * Low overhead, high performance, ready for anything.
 *
 * For more information, visit https://github.com/citomni
 *
 * Copyright (c) 2012-present Lars Grove Mortensen
 * SPDX-License-Identifier: MIT
 *
 * For full copyright, trademark, and license information,
 * please see the LICENSE file distributed with this source code.
 */

namespace CitOmni\Image\Exception;


/**
 * ImagePixelLimitException: Exception for a source image with more pixels than image.max_pixels allows.
 *
 * Gives an adapter that takes images from users the size of the image and the limit as values, so
 * it can tell the user both without parsing the message. The wording is left to the adapter.
 *
 * Rules:
 * - Throw it for the source image only. An overlay or a planned output above the limit comes from
 *   the output specification, and its size would mislead whoever supplied the image.
 */
class ImagePixelLimitException extends ImageInputException {

	/**
	 * Create the exception with the size of the image and the limit that it exceeds.
	 *
	 * @param  string  $message  Human-readable message.
	 * @param  int  $width  Width in pixels, as the image is displayed. For HEIC and AVIF the width of the coded frame, which can be larger than the picture.
	 * @param  int  $height  Height in pixels, measured as $width.
	 * @param  int  $maxPixels  The limit: The largest allowed product of width and height.
	 */
	public function __construct(string $message, public readonly int $width, public readonly int $height, public readonly int $maxPixels) {
		parent::__construct($message);
	}


}
