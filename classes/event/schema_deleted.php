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

namespace local_servicemanager\event;

/**
 * A web service schema was deleted.
 *
 * @package    local_servicemanager
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class schema_deleted extends schema_event {
    /**
     * The name of the event.
     *
     * @return string The name.
     */
    public static function get_name(): string {
        return get_string('eventschemadeleted', 'local_servicemanager');
    }

    /**
     * What the person did, as the log describes it.
     *
     * @return string The action.
     */
    protected function action(): string {
        return 'deleted the web service schema';
    }

    /**
     * The schema no longer has a page, so the event leads to the dashboard.
     *
     * @return \moodle_url The address.
     */
    public function get_url(): \moodle_url {
        return new \moodle_url('/local/servicemanager/pages/dashboard.php');
    }

    /**
     * Set the kind of operation.
     */
    protected function init(): void {
        parent::init();
        $this->data['crud'] = 'd';
    }
}
