import React, { useEffect, useMemo, useState } from 'react';
import tw from 'twin.macro';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faBorderAll, faListUl } from '@fortawesome/free-solid-svg-icons';
import Input from '@/components/elements/Input';
import ServerContentBlock from '@/components/elements/ServerContentBlock';
import PluginInstallerCard, { PluginInstallerItem } from '@/components/server/plugin-installer/PluginInstallerCard';
import PluginInstallerRow from '@/components/server/plugin-installer/PluginInstallerRow';
import { Button } from '@/components/elements/button/index';
import { ServerContext } from '@/state/server';
import getPlugins, { GamePlugin as ApiPlugin } from '@/api/server/getPlugins';
import installPlugin from '@/api/server/installPlugin';
import uninstallPlugin from '@/api/server/uninstallPlugin';
import SpinnerOverlay from '@/components/elements/SpinnerOverlay';

type ViewMode = 'cards' | 'rows';

const PluginInstallerContainer = () => {
    const uuid = ServerContext.useStoreState((state) => state.server.data!.uuid);
    const [plugins, setPlugins] = useState<PluginInstallerItem[]>([]);
    const [activeCategory, setActiveCategory] = useState<string>('All');
    const [search, setSearch] = useState('');
    const [viewMode, setViewMode] = useState<ViewMode>('cards');
    const [installedIds, setInstalledIds] = useState<Set<number>>(new Set());
    const [busy, setBusy] = useState(false);
    const [busyMessage, setBusyMessage] = useState('');

    useEffect(() => {
        getPlugins(uuid)
            .then((data) => {
                const mapped = data.map((p: ApiPlugin) => ({
                    id: p.id,
                    name: p.name,
                    version: p.version || '',
                    category: p.category || 'Uncategorized',
                    description: p.description || '',
                    tagLine: p.tagLine || p.category || '',
                    installed: Boolean(p.installed),
                }));
                setPlugins(mapped);
                setInstalledIds(new Set(mapped.filter((p) => p.installed).map((p) => p.id)));
            })
            .catch((error) => {
                console.error(error);
                setPlugins([]);
            });
    }, [uuid]);

    const categories = useMemo(() => {
        const unique = Array.from(new Set(plugins.map((plugin) => plugin.category || 'Uncategorized')));
        return ['All', ...unique];
    }, [plugins]);

    const filteredPlugins = useMemo(() => {
        const term = search.trim().toLowerCase();
        return plugins
            .filter((plugin) => activeCategory === 'All' || (plugin.category || 'Uncategorized') === activeCategory)
            .filter(
                (plugin) =>
                    !term ||
                    plugin.name.toLowerCase().includes(term) ||
                    (plugin.description || '').toLowerCase().includes(term) ||
                    (plugin.tagLine && plugin.tagLine.toLowerCase().includes(term))
            )
            .sort((a, b) => {
                const aInstalled = installedIds.has(a.id);
                const bInstalled = installedIds.has(b.id);
                if (aInstalled === bInstalled) {
                    return a.name.localeCompare(b.name);
                }
                return aInstalled ? -1 : 1;
            })
            .map((plugin) => ({
                ...plugin,
                installed: installedIds.has(plugin.id),
            }));
    }, [activeCategory, installedIds, search, plugins]);

    const toggleInstall = (plugin: PluginInstallerItem, install: boolean) => {
        const action = install ? installPlugin(uuid, plugin.id) : uninstallPlugin(uuid, plugin.id);

        setBusy(true);
        setBusyMessage(install ? 'Please wait, installing gameplugin...' : 'Please wait, uninstalling gameplugin...');

        action
            .then(() => {
                setInstalledIds((current) => {
                    const next = new Set(current);
                    if (install) {
                        next.add(plugin.id);
                    } else {
                        next.delete(plugin.id);
                    }
                    return next;
                });
            })
            .catch((error) => {
                console.error(error);
            })
            .finally(() => {
                setBusy(false);
                setBusyMessage('');
            });
    };

    return (
        <ServerContentBlock title={'Gameplugin Installer'}>
            <div css={tw`flex flex-col gap-4 relative`}>
                <SpinnerOverlay visible={busy} fixed backgroundOpacity={0.6}>
                    <p css={tw`mt-4 text-neutral-200 font-semibold`}>{busyMessage || 'Please wait...'}</p>
                </SpinnerOverlay>
                <div css={tw`flex flex-wrap items-center gap-3 justify-between rounded bg-neutral-900 px-3 py-2 border border-neutral-800`}>
                    <div css={tw`flex flex-wrap items-center gap-2`}>
                        {categories.map((category) => {
                            const isActive = category === activeCategory;
                            return (
                                <button
                                    key={category}
                                    type={'button'}
                                    onClick={() => setActiveCategory(category)}
                                    css={[
                                        tw`rounded px-4 py-2 text-xs font-semibold uppercase transition-colors duration-150 border`,
                                        isActive
                                            ? tw`bg-neutral-700 border-neutral-500 text-neutral-100`
                                            : tw`bg-neutral-800 border-neutral-700 text-neutral-400 hover:text-neutral-200`,
                                    ]}
                                >
                                    {category}
                                </button>
                            );
                        })}
                    </div>
                    <div css={tw`flex items-center gap-2`}>
                        <Button.Text
                            type={'button'}
                            shape={Button.Shapes.IconSquare}
                            size={Button.Sizes.Small}
                            variant={Button.Variants.Secondary}
                            onClick={() => setViewMode('cards')}
                            aria-pressed={viewMode === 'cards'}
                            className={viewMode === 'cards' ? 'bg-neutral-700 text-neutral-100' : ''}
                        >
                            <FontAwesomeIcon icon={faBorderAll} />
                        </Button.Text>
                        <Button.Text
                            type={'button'}
                            shape={Button.Shapes.IconSquare}
                            size={Button.Sizes.Small}
                            variant={Button.Variants.Secondary}
                            onClick={() => setViewMode('rows')}
                            aria-pressed={viewMode === 'rows'}
                            className={viewMode === 'rows' ? 'bg-neutral-700 text-neutral-100' : ''}
                        >
                            <FontAwesomeIcon icon={faListUl} />
                        </Button.Text>
                    </div>
                </div>

                <div css={tw`rounded bg-neutral-900 border border-neutral-800`}>
                    <Input
                        type={'text'}
                        placeholder={'Search plugins'}
                        value={search}
                        onChange={(e) => setSearch(e.currentTarget.value)}
                        css={tw`bg-neutral-900 border-none focus:ring-0 text-neutral-100 placeholder:text-neutral-500`}
                    />
                </div>

                {viewMode === 'cards' ? (
                    <div css={tw`grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3`}>
                        {filteredPlugins.map((plugin) => (
                            <PluginInstallerCard
                                key={plugin.id}
                                plugin={plugin}
                                onInstall={(item) => toggleInstall(item, true)}
                                onUninstall={(item) => toggleInstall(item, false)}
                                disabled={busy}
                            />
                        ))}
                    </div>
                ) : (
                    <div css={tw`flex flex-col gap-2`}>
                        {filteredPlugins.map((plugin) => (
                            <PluginInstallerRow
                                key={plugin.id}
                                plugin={plugin}
                                onInstall={(item) => toggleInstall(item, true)}
                                onUninstall={(item) => toggleInstall(item, false)}
                                disabled={busy}
                            />
                        ))}
                    </div>
                )}

                {!filteredPlugins.length && (
                    <div css={tw`rounded border border-dashed border-neutral-700 bg-neutral-900 p-6 text-center`}>
                        <p css={tw`text-sm text-neutral-300`}>No plugins match your filters yet.</p>
                    </div>
                )}
            </div>
        </ServerContentBlock>
    );
};

export default PluginInstallerContainer;
