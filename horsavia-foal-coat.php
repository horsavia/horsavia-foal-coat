<?php
/**
 * Plugin Name:       Horsavia Foal Coat
 * Plugin URI:        https://www.horsavia.com/en/tools/foal-color-calculator
 * Description:       Let visitors predict the coat of a foal from your stallions, right on your stud website.
 * Version:           0.1.1
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Horsavia
 * Author URI:        https://www.horsavia.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       horsavia-foal-coat
 */

namespace Horsavia\FoalCoat;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VERSION      = '0.1.1';
const STALLION     = 'horsavia_stallion';
const COAT_META    = '_horsavia_foal_coat';
const LINK_META    = '_horsavia_foal_coat_stallion';
const SHORTCODE    = 'horsavia_foal_coat';
const FRAME_SCRIPT = 'horsavia-foal-coat-frame';
const SETTINGS     = 'horsavia_foal_coat_settings';
const CREDIT_ASKED = 'horsavia_foal_coat_credit_asked';

define( __NAMESPACE__ . '\FILE', __FILE__ );

require_once __DIR__ . '/includes/genetics.php';
require_once __DIR__ . '/includes/stallion.php';
require_once __DIR__ . '/includes/page-link.php';
require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/render.php';
require_once __DIR__ . '/includes/credit.php';
require_once __DIR__ . '/includes/block.php';
