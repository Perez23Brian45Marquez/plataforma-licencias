import clienteAxios from '../../../api/axios';

export const getTiposLicencia = (page = 1) => {
    return clienteAxios.get(`/tipos-licencia?page=${page}`);
};