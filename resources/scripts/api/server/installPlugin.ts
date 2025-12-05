import http from '@/api/http';

export default (uuid: string, pluginId: number) =>
    http.post(`/api/client/servers/${uuid}/gameplugins/install`, {
        plugin_id: pluginId,
    });
