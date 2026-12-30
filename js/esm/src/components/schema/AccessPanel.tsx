/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * What the consumer of a schema gets and what it needs: the token, the files it may move, the plugins it requires and the extra capabilities.
 *
 * @module     local_servicemanager/components/schema/AccessPanel
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import type {SchemaDetailProps, Text} from '../../types';
import ChipList from '../common/ChipList';
import CopyButton from '../common/CopyButton';
import Icon from '../common/Icon';
import IconButton from '../common/IconButton';
import Panel from '../common/Panel';

interface AccessPanelProps {
    props: SchemaDetailProps;
    /** The token that was just made, shown once next to the button that made it. */
    freshToken: string | null;
    busy: boolean;
    onMakeToken: () => void;
    text: Text;
}

const AccessPanel = ({props, freshToken, busy, onMakeToken, text}: AccessPanelProps) => {
    const {requirements, extraCapabilities, schema, expiry, isHistory, canManage} = props;
    let tokenState: 'none' | 'expired' | 'active' = 'none';
    if (schema.hasToken) {
        tokenState = expiry.expired ? 'expired' : 'active';
    }
    const tokenTone = {none: 'secondary', expired: 'danger', active: 'success'}[tokenState];
    const file = (on: boolean, icon: string, label: string, title: string) => <span className={`badge rounded-pill text-bg-${on ? 'success' : 'secondary'}`} title={title}>
        <Icon name={icon} gap />{label}
    </span>;

    return <Panel title={text('guided_access')} icon="shield-halved" region="access">
        <dl className="row mx-0 mb-0">
            {!isHistory && <>
                <dt className="col-sm-4 fw-normal text-muted px-0 py-2 mb-0 border-bottom">{text('tile_token')}</dt>
                <dd className="col-sm-8 px-0 py-2 mb-0 border-bottom">
                    <span className={`badge rounded-pill text-bg-${tokenTone}`}>{text(`token_${tokenState}`)}</span>
                    {canManage && <span className="ms-2">
                        <IconButton
                            icon={schema.hasToken ? 'rotate' : 'key'}
                            label={text(schema.hasToken ? 'action_regenerate_token' : 'action_generate_token')}
                            onClick={onMakeToken}
                            disabled={busy}
                        />
                    </span>}
                    {expiry.text && <div
                        className={`small ${expiry.expired ? 'text-danger' : 'text-body-secondary'}`}
                        data-region="token-expiry"
                    >
                        {expiry.text}
                    </div>}
                    {freshToken && <div className="alert alert-success mb-0 d-grid gap-2" data-region="fresh-token">
                        <code className="font-monospace text-break">{freshToken}</code>
                        <CopyButton value={freshToken} text={text} compact />
                        <div className="small text-body-secondary">{text('token_shown_once')}</div>
                    </div>}
                </dd>
                <dt className="col-sm-4 fw-normal text-muted px-0 py-2 mb-0 border-bottom">{text('req_file_access')}</dt>
                <dd className="col-sm-8 px-0 py-2 mb-0 border-bottom d-flex flex-wrap align-items-center gap-1">
                    {file(requirements.downloadFiles, 'download', text('req_download_files'), text(requirements.downloadFiles ? 'req_download_files_enabled' : 'req_download_files_disabled'))}
                    {file(requirements.uploadFiles, 'upload', text('req_upload_files'), text(requirements.uploadFiles ? 'req_upload_files_enabled' : 'req_upload_files_disabled'))}
                </dd>
            </>}
            {requirements.plugins.length > 0 && <>
                <dt className="col-sm-4 fw-normal text-muted px-0 py-2 mb-0 border-bottom">{text('req_plugins')}</dt>
                <dd className="col-sm-8 px-0 py-2 mb-0 border-bottom">
                    {requirements.plugins.map((plugin) => <div key={plugin.name}>
                        <span className={plugin.installed ? 'text-success' : 'text-warning'}>
                            <Icon name={plugin.installed ? 'circle-check' : 'triangle-exclamation'} gap />
                        </span>
                        <span className="font-monospace small">{plugin.name}</span>
                        {!plugin.installed && <small className="text-body-secondary ms-1">{text('function_missing')}</small>}
                    </div>)}
                </dd>
            </>}
            {extraCapabilities.length > 0 && <>
                <dt className="col-sm-4 fw-normal text-muted px-0 py-2 mb-0 border-bottom">{text('extra_capabilities')}</dt>
                <dd className="col-sm-8 px-0 py-2 mb-0 border-bottom">
                    <ChipList
                        title={text('extra_capabilities')}
                        names={extraCapabilities}
                        text={text}
                        chip={(capability) => {
                            const [plugin, name] = capability.split(':');
                            return <code key={capability} className="badge border rounded-pill text-bg-secondary font-monospace fw-normal" title={capability}>
                                <span className="text-muted">{plugin}</span>{name !== undefined && <span>:{name}</span>}
                            </code>;
                        }}
                    />
                </dd>
            </>}
        </dl>
    </Panel>;
};

export default AccessPanel;
