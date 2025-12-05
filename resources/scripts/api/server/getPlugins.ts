import http from '@/api/http';

export interface GamePlugin {
    id: number;
    name: string;
    version?: string | null;
    category?: string | null;
    description?: string | null;
    tagLine?: string | null;
    installed?: boolean;
}

interface Response {
    data: GamePlugin[];
}

export default (uuid: string) =>
    http.get<Response>(`/api/client/servers/${uuid}/gameplugins`).then((res) => res.data.data);
