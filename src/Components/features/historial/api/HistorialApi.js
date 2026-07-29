import clienteAxios from '../../../api/axios';

export const getHistoriales = (page = 1) => {
    return clienteAxios.get(`/historiales?page=${page}`);
};