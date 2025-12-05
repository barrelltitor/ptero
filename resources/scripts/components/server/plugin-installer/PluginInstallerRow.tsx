import React from 'react';
import tw from 'twin.macro';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faDownload, faTrashAlt } from '@fortawesome/free-solid-svg-icons';
import Tooltip from '@/components/elements/tooltip/Tooltip';
import { PluginInstallerItem } from '@/components/server/plugin-installer/PluginInstallerCard';

interface Props {
    plugin: PluginInstallerItem;
    onInstall: (plugin: PluginInstallerItem) => void;
    onUninstall: (plugin: PluginInstallerItem) => void;
    disabled?: boolean;
}

const PluginInstallerRow = ({ plugin, onInstall, onUninstall, disabled }: Props) => {
    const isInstalled = Boolean(plugin.installed);
    const actionIcon = isInstalled ? faTrashAlt : faDownload;
    const actionLabel = isInstalled ? 'Uninstall plugin' : 'Install plugin';
    const actionHandler = isInstalled ? onUninstall : onInstall;

    return (
        <div
            css={tw`flex items-center justify-between gap-4 rounded border border-neutral-700 bg-neutral-900 px-4 py-3 transition-colors duration-150 hover:border-neutral-500 hover:bg-neutral-800`}
        >
            <div css={tw`flex-1 min-w-0`}>
                <div css={tw`flex flex-wrap items-baseline gap-2`}>
                    <span css={tw`text-sm font-semibold text-neutral-100`}>{plugin.name}</span>
                    {plugin.version && <span css={tw`text-xs font-semibold text-neutral-500`}>{plugin.version}</span>}
                </div>
                <p css={tw`text-xs text-neutral-300 line-clamp-2`}>{plugin.description}</p>
                <p css={tw`text-[11px] font-semibold uppercase text-neutral-500 mt-1`}>
                    {plugin.tagLine || plugin.category}
                </p>
            </div>
            <Tooltip placement={'left'} content={actionLabel}>
                <button
                    type={'button'}
                    aria-label={actionLabel}
                    onClick={() => !disabled && actionHandler(plugin)}
                    disabled={disabled}
                    css={tw`flex h-9 w-9 items-center justify-center rounded bg-neutral-800 text-neutral-200 transition-colors duration-150 hover:bg-neutral-700 disabled:opacity-50 disabled:cursor-not-allowed`}
                >
                    <FontAwesomeIcon icon={actionIcon} />
                </button>
            </Tooltip>
        </div>
    );
};

export default PluginInstallerRow;
