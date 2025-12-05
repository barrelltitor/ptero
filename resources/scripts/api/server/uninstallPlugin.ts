import http from '@/api/http';

export default (uuid: string, pluginId: number) =>
    http.post(`/api/client/servers/${uuid}/gameplugins/uninstall`, {
        plugin_id: pluginId,
    });
