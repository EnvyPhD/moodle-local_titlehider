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
 * Hook callbacks for local_titlehider.
 *
 * @package    local_titlehider
 * @copyright  2026 - Marius J. H. Johansen
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_titlehider;

/**
 * Hook callback handler for local_titlehider.
 */
class hook_callbacks {

    /**
     * Fires just before HTTP headers are sent, after set_title() has been called.
     *
     * If the admin toggle is enabled and we are on a user profile page,
     * override the page title to omit the user's full name, keeping only
     * the "Public Profile" label to avoid leaking sensitive data.
     *
     * @param \core\hook\output\before_http_headers $hook
     */
    public static function before_http_headers(\core\hook\output\before_http_headers $hook): void {
        global $PAGE;

        if ($PAGE->pagetype !== 'user-profile') {
            return;
        }

        if (!get_config('local_titlehider', 'hideusernameintitle')) {
            return;
        }

        $PAGE->set_title(get_string('publicprofile'));
    }
}
