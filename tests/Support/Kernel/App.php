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

namespace CitOmni\Image\Tests\Support\Kernel;

use CitOmni\Kernel\Cfg;

/**
 * App: Test double for CitOmni\Kernel\App with the cfg that a case gives it.
 *
 * Lets a suite construct the services of the package without booting an app. The kernel's own
 * App needs a config directory and the Registry of a mode package.
 *
 * Rules:
 * - Behave like the kernel App wherever code under test can tell; a difference makes a suite
 *   pass for code that fails in an app.
 * - Add a member when code under test needs it. Until then, a use of it fails the case.
 */
final class App {

	/** Configuration of this app. */
	public readonly Cfg $cfg;


	/**
	 * Create an app with the given configuration.
	 *
	 * @param  array<string,mixed>  $cfg  Configuration, as the kernel would have merged it.
	 */
	public function __construct(array $cfg) {
		$this->cfg = new Cfg($cfg);
	}

}
