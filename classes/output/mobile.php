<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Mobile output class for block_sitestats.
 *
 * @package   block_sitestats
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_sitestats\output;

defined('MOODLE_INTERNAL') || die();

use context_system;

/**
 * Mobile output class for block_sitestats.
 *
 * @package   block_sitestats
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class mobile {

    /**
     * Returns the block view for the Moodle mobile app.
     *
     * @param array $args Arguments from tool_mobile_get_content WS
     * @return array
     */
    public static function mobile_block_view($args) {
        global $PAGE;

        $PAGE->set_context(context_system::instance());
        $renderer = $PAGE->get_renderer('block_sitestats');

        $renderable = new main();
        $data = $renderable->export_for_template($renderer);
        $html = $renderer->render_from_template('block_sitestats/mobile_view', $data);

        return [
            'templates' => [
                [
                    'id' => 'main',
                    'html' => $html,
                ],
            ],
            'javascript' => '',
            'otherdata' => [],
            'files' => [],
        ];
    }
}
