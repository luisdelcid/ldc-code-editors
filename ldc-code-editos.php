<?php
/*
 * Plugin Name: Code editors
 * Plugin URI: https://github.com/luisdelcid/ldc-code-editors
 * Description: Adds CSS, HTML, JavaScript and Less code editors in either the Appearance menu or Themer Layouts (Beaver Themer).
 * Version: 26.3.8
 * Requires at least: 5.6
 * Requires PHP: 5.6
 * Author: Luis del Cid
 * Author URI: https://github.com/luisdelcid
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ldc-code-editors
 * Update URI: https://github.com/luisdelcid/ldc-code-editors
 */

/*
 * This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 2 of the License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

// Don't load directly.
if(!defined('ABSPATH')){
    die('-1');
}

// Sets up plugin loader.
require_once 'classes/loader.php';

// Load the plugin.
LDC\Code_Editors\Loader::load(__FILE__);
