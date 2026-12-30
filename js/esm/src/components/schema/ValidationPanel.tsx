/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * What the last nightly validation of a schema found: its errors and its warnings, or that there were none.
 *
 * @module     local_servicemanager/components/schema/ValidationPanel
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import type {Text, ValidationSummary} from '../../types';
import Panel from '../common/Panel';
import HealthFindings from './HealthFindings';

interface ValidationPanelProps {
    validation: ValidationSummary;
    text: Text;
}

const ValidationPanel = ({validation, text}: ValidationPanelProps) => <Panel
    title={text('validation_title')}
    icon="check"
    region="validation"
    actions={<span className="small text-body-secondary">{validation.time}</span>}
>
    {validation.passed && <p className="mb-0">
        <span className="badge rounded-pill text-bg-success">{text('validation_passed')}</span>
    </p>}
    {(validation.groups ?? []).map((group) => <div key={group.tone} className="mb-3">
        <h4 className="h6 text-uppercase small text-body-secondary mb-2">{group.label}</h4>
        <HealthFindings check={{
            tone: group.tone,
            icon: group.icon,
            findings: group.findings.map((finding) => ({label: '', text: finding.text})),
        }} />
    </div>)}
</Panel>;

export default ValidationPanel;
