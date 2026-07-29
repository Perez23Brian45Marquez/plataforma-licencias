import clienteAxios from '../../../api/axios';

export const getJustificativos = (page = 1) => {
    return clienteAxios.get(`/justificativos?page=${page}`);
};