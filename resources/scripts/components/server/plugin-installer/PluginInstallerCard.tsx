import React from 'react';
import tw from 'twin.macro';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faDownload, faTrashAlt } from '@fortawesome/free-solid-svg-icons';
import Tooltip from '@/components/elements/tooltip/Tooltip';

export interface PluginInstallerItem {
    id: number;
    name: string;
    version: string;
    description: string;
    category: string;
    tagLine?: string;
    installed?: boolean;
}

interface Props {
    plugin: PluginInstallerItem;
    onInstall: (plugin: PluginInstallerItem) => void;
    onUninstall: (plugin: PluginInstallerItem) => void;
    disabled?: boolean;
}

const PluginInstallerCard = ({ plugin, onInstall, onUninstall, disabled }: Props) => {
    const isInstalled = Boolean(plugin.installed);
    const actionIcon = isInstalled ? faTrashAlt : faDownload;
    const actionLabel = isInstalled ? 'Uninstall gameplugin' : 'Install gameplugin';
    const actionHandler = isInstalled ? onUninstall : onInstall;

    return (
        <div
            css={tw`flex items-start justify-between gap-4 rounded border border-neutral-700 bg-neutral-900 p-4 transition-colors duration-150 hover:border-neutral-500 hover:bg-neutral-800`}
        >
            <div css={tw`flex-1 min-w-0`}>
                <div css={tw`flex items-center gap-2`}>
                    <p css={tw`text-base font-semibold text-neutral-100 truncate`}>{plugin.name}</p>
                    {plugin.version && (
                        <span css={tw`text-xs font-semibold tracking-wide text-neutral-400`}>{plugin.version}</span>
                    )}
                </div>
                <p css={tw`mt-1 text-sm text-neutral-300 line-clamp-2`}>{plugin.description}</p>
                <p css={tw`mt-2 text-xs font-semibold uppercase text-neutral-400`}>
                    {plugin.tagLine || plugin.category}
                </p>
            </div>
            <Tooltip placement={'left'} content={actionLabel}>
                <button
                    type={'button'}
                    aria-label={actionLabel}
                    onClick={() => !disabled && actionHandler(plugin)}
                    disabled={disabled}
                    css={tw`flex h-10 w-10 items-center justify-center rounded bg-neutral-900 text-neutral-200 transition-colors duration-150 hover:bg-neutral-700 disabled:opacity-50 disabled:cursor-not-allowed`}
                >
                    <FontAwesomeIcon icon={actionIcon} />
                </button>
            </Tooltip>
        </div>
    );
};

export default PluginInstallerCard;
