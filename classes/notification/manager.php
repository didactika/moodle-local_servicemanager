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

namespace local_servicemanager\notification;

/**
 * Mails the report of the health checks.
 *
 * @package    local_servicemanager
 * @author     Eduardo Estrada <me@e2rd0.com>
 * @author     Hector Arrechea
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class manager {
    /** Brand colour used when the theme declares none. Moodle teal. */
    const FALLBACK_COLOR = '#0f6674';

    /** Marker ID for a recipient that is an address rather than a Moodle user. */
    const EXTERNAL_RECIPIENT_ID = -1;

    /**
     * Send daily report of health issues (and optionally healthy status)
     *
     * @param array $issues Array of issues with 'schema' and 'result'
     * @param array $healthyschemas Array of healthy schemas
     */
    public function send_daily_report(array $issues, array $healthyschemas = []): void {
        global $OUTPUT;

        $recipients = $this->get_notification_recipients();
        if (empty($recipients)) {
            return;
        }

        $site = get_site();
        $context = array_merge(
            $this->report_context($site, $issues, $healthyschemas),
            $this->branding_context(),
            $this->status_context($issues),
            [
                'issues' => $this->describe_issues($issues),
                'healthy_schemas' => $this->describe_healthy_schemas($healthyschemas),
            ]
        );

        $htmlbody = $OUTPUT->render_from_template('local_servicemanager/email_health_report', $context);
        $subject = $site->shortname . ': ' . get_string('healthcheck_report_subject', 'local_servicemanager');

        $this->deliver($recipients, $subject, strip_tags($htmlbody), $htmlbody);
    }

    /**
     * Send the report of the schemas that started to fail validation, or fail in another way.
     *
     * An error of validation is as severe as a critical check, so every notification level asks for it.
     *
     * @param array $issues Array of issues with 'schema' and 'result', whose status is critical
     */
    public function send_validation_report(array $issues): void {
        global $OUTPUT;

        $recipients = $this->get_notification_recipients();
        if (empty($recipients)) {
            return;
        }

        $site = get_site();
        $subject = get_string('validationreport_subject', 'local_servicemanager');
        $context = array_merge(
            $this->report_context($site, $issues, []),
            $this->branding_context(),
            $this->status_context($issues),
            [
                'report_title' => $subject,
                'status_text' => get_string('validationreport_failed', 'local_servicemanager', count($issues)),
                'summary_text' => get_string('validationreport_summary', 'local_servicemanager'),
                'issues' => $this->describe_issues($issues),
                'healthy_schemas' => [],
            ]
        );

        $htmlbody = $OUTPUT->render_from_template('local_servicemanager/email_health_report', $context);

        $this->deliver($recipients, $site->shortname . ': ' . $subject, strip_tags($htmlbody), $htmlbody);
    }

    /**
     * Site-level part of the report template context.
     *
     * @param \stdClass $site Site record from get_site()
     * @param array $issues Array of issues
     * @param array $healthyschemas Array of healthy schemas
     * @return array
     */
    protected function report_context(\stdClass $site, array $issues, array $healthyschemas): array {
        global $CFG;

        return [
            // Underscores to hyphens, the way core's get_html_lang() builds it:
            // Moodle names packs es_mx, the lang attribute wants es-mx.
            'lang' => str_replace('_', '-', current_language()),
            'report_title' => get_string('healthcheck_report_subject', 'local_servicemanager'),
            'site_name' => $site->fullname,
            'site_url' => $CFG->wwwroot,
            'report_date' => userdate(time()),
            'dashboard_url' => (new \moodle_url('/local/servicemanager/pages/dashboard.php'))->out(false),
            'has_issues' => !empty($issues),
            'has_healthy' => !empty($healthyschemas),
        ];
    }

    /**
     * Logo and brand colour taken from the current theme.
     *
     * Branding is decoration, so a theme that cannot answer must not stop the
     * report going out: any failure falls back to the default colour.
     *
     * @return array
     */
    protected function branding_context(): array {
        global $CFG;

        $context = ['primary_color' => self::FALLBACK_COLOR];

        try {
            $logourl = $this->get_theme_logo_url();
            if ($logourl) {
                $context['logo_url'] = $logourl;
            }

            $brandcolor = get_config('theme_' . $CFG->theme, 'brandcolor');
            if ($brandcolor) {
                $context['primary_color'] = $brandcolor;
            }
        } catch (\Exception $e) {
            $context['primary_color'] = self::FALLBACK_COLOR;
        }

        return $context;
    }

    /**
     * Headline strings, which depend only on whether anything is wrong.
     *
     * @param array $issues Array of issues
     * @return array
     */
    protected function status_context(array $issues): array {
        if (!empty($issues)) {
            return [
                'status_class' => 'danger',
                'status_style' => 'background-color: #dc3545; color: #ffffff;',
                'status_text' => get_string('healthcheck_issues_found', 'local_servicemanager', count($issues)),
                'summary_text' => get_string('healthcheck_issues_summary', 'local_servicemanager'),
            ];
        }

        return [
            'status_class' => 'success',
            'status_style' => 'background-color: #28a745; color: #ffffff;',
            'status_text' => get_string('healthcheck_all_healthy', 'local_servicemanager'),
            'summary_text' => get_string('healthcheck_healthy_summary', 'local_servicemanager'),
        ];
    }

    /**
     * Flatten issues into rows the template can render.
     *
     * @param array $issues Array of issues with 'schema' and 'result'
     * @return array
     */
    protected function describe_issues(array $issues): array {
        $rows = [];

        foreach ($issues as $issue) {
            $schema = $issue['schema'];
            $result = $issue['result'];

            $rows[] = [
                'name' => $schema->name,
                'schema_id' => $schema->schema_id,
                'status' => $result['status'], // Either warning or critical.
                'status_label' => strtoupper($result['status']),
                // The mail is read outside Moodle, so its colours are written on the element and not in a stylesheet.
                'badge_style' => $result['status'] === 'warning'
                    ? 'background-color: #ffc107; color: #212529;'
                    : 'background-color: #dc3545; color: #ffffff;',
                'messages' => explode('; ', $result['message']),
                'view_url' => (new \moodle_url(
                    '/local/servicemanager/pages/view.php',
                    ['id' => $schema->id]
                ))->out(false),
            ];
        }

        return $rows;
    }

    /**
     * Flatten healthy schemas into rows the template can render.
     *
     * @param array $schemas Schema records
     * @return array
     */
    protected function describe_healthy_schemas(array $schemas): array {
        $rows = [];

        foreach ($schemas as $schema) {
            $rows[] = [
                'name' => $schema->name,
                'schema_id' => $schema->schema_id,
            ];
        }

        return $rows;
    }

    /**
     * Mail one message to every recipient.
     *
     * External addresses carry a marker ID instead of a real user ID, but
     * email_to_user() only needs the address, so both kinds are sent the same way.
     *
     * @param array $recipients User objects
     * @param string $subject Subject
     * @param string $textbody Plain text body
     * @param string $htmlbody HTML body
     */
    protected function deliver(array $recipients, string $subject, string $textbody, string $htmlbody): void {
        $noreplyuser = \core_user::get_noreply_user();

        foreach ($recipients as $recipient) {
            email_to_user($recipient, $noreplyuser, $subject, $textbody, $htmlbody);
        }
    }

    /**
     * Get recipients based on settings
     *
     * Uses notification_emails from settings and optionally site admins
     *
     * @return array User objects
     */
    protected function get_notification_recipients(): array {
        return $this->add_admin_recipients($this->configured_recipients());
    }

    /**
     * Recipients named in the notification_emails setting.
     *
     * Keys are the user ID for real users and a prefixed address otherwise, so
     * an address repeated in the setting cannot produce two copies of the mail.
     *
     * @return array User objects
     */
    protected function configured_recipients(): array {
        global $DB;

        $emailsconfig = get_config('local_servicemanager', 'notification_emails');
        if (empty($emailsconfig)) {
            return [];
        }

        $recipients = [];

        $emails = array_filter(
            array_map('trim', explode(',', $emailsconfig)),
            static fn(string $email): bool => $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) !== false
        );
        // The users that have those addresses are read once; when several have the same address the first is the one.
        $users = [];
        foreach (array_chunk(array_values($emails), 100) as $chunk) {
            $found = $DB->get_records_list('user', 'email', $chunk, 'id', '*', 0, count($chunk) * 10);
            foreach ($found as $candidate) {
                if (!$candidate->deleted && !$candidate->suspended) {
                    $users[$candidate->email] = $users[$candidate->email] ?? $candidate;
                }
            }
        }

        foreach ($emails as $email) {
            $user = $users[$email] ?? null;
            if ($user) {
                $recipients[$user->id] = $user;
            } else {
                $recipients['external_' . $email] = $this->external_recipient($email);
            }
        }

        return $recipients;
    }

    /**
     * Add site admins unless the setting turns them off.
     *
     * @param array $recipients Recipients gathered so far
     * @return array User objects
     */
    protected function add_admin_recipients(array $recipients): array {
        $notifyadmins = get_config('local_servicemanager', 'notify_admins');
        if ($notifyadmins !== false && !$notifyadmins) {
            return $recipients;
        }

        $known = array_column($recipients, 'email');

        foreach (get_admins() as $admin) {
            if (!in_array($admin->email, $known)) {
                $recipients[$admin->id] = $admin;
                $known[] = $admin->email;
            }
        }

        return $recipients;
    }

    /**
     * Build a stand-in user for an address that belongs to no Moodle account.
     *
     * @param string $email Email address
     * @return \stdClass
     */
    protected function external_recipient(string $email): \stdClass {
        global $CFG;

        $user = new \stdClass();
        $user->id = self::EXTERNAL_RECIPIENT_ID;
        $user->email = $email;
        // Every name field is there, as the mail functions ask for them; the address is the name the mail shows.
        foreach (\core_user\fields::get_name_fields() as $field) {
            $user->$field = '';
        }
        $user->firstname = $email;
        $user->mailformat = 1;
        $user->mnethostid = $CFG->mnet_localhost_id ?? 1;

        return $user;
    }

    /**
     * Get theme logo URL safely
     *
     * @return string|null URL or null
     */
    protected function get_theme_logo_url(): ?string {
        // Moodle stores logos in core_admin, not in the theme.
        $logo = get_config('core_admin', 'logo');
        if (empty($logo)) {
            return null;
        }

        // Build URL matching core's approach.
        $syscontext = \context_system::instance();
        $filepath = '200x200/'; // Standard size.

        $url = \moodle_url::make_pluginfile_url(
            $syscontext->id,
            'core_admin',
            'logo',
            $filepath,
            theme_get_revision(),
            $logo
        );

        return $url->out(false);
    }
}
