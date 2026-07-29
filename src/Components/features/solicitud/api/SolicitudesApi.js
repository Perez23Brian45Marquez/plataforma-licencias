import clienteAxios from '../../../api/axios';

export const getSolicitudes = (page = 1) => {
    return clienteAxios.get(`/solicitudes?page=${page}`);
};