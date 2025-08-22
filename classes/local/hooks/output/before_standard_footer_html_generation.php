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

namespace tool_chinsert\local\hooks\output;
use tool_chinsert\chinsert;
/**
 * Class before_standard_footer_html_generation
 *
 * @package    tool_chinsert
 * @copyright  2025 2024 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class before_standard_footer_html_generation {

    /**
     * Allows plugins to add any elements to the page footer.
     *
     * @param \core\hook\output\before_standard_footer_html_generation $hook
     */
    public static function callback(\core\hook\output\before_standard_footer_html_generation $hook): void {
        global $PAGE;
        $pagetype = $PAGE->pagetype;
        if ($pagetype !== "question-type-stack") {
            return;
        }

        // if (!get_config('tool_chinsert', 'enabled')) {
        //     return;
        // }

        $content = '';
        //$content .= chinsert::get_elements();
        $content = self::get_elements();

        $hook->add_html($content);
    }
    public static function get_elements() :string {
        $content = '<textarea id="chinsert_textarea" name="chinsert_textarea" rows="10" cols="50"></textarea>';
        $content .= '<h1> Hello Hello  </h1>';
        $content .= self::insert_elements('fitem_id_name', $content);
        return $content;
    }
    public static function insert_elements(string $anchor, string $content) :string {
        return "
        <h1> hello</h1>
        <script>
        const content = document.getElementById('chinsert_textarea');
            const anchor = document.getElementById('{$anchor}');
            function insertAfter(referenceNode, newNode) {
                referenceNode.parentNode.insertBefore(newNode, referenceNode.nextSibling);
            }

            insertAfter(anchor, content);
            </script>";
    }
}
