import { useState, useEffect, useCallback } from 'react';
import { getSolicitudes } from '../api/SolicitudesApi';

export const useSolicitudes = (pageInicial = 1) => {
    const [solicitudes, setSolicitudes] = useState([]);
    const [paginacion, setPaginacion] = useState({});
    const [cargando, setCargando] = useState(true);
    const [page, setPage] = useState(pageInicial);

    const cargarSolicitudes = useCallback(() => {
        setCargando(true);
        getSolicitudes(page)
            .then((res) => {
                // Laravel Resource Paginated retorna en res.data.data los registros
                // y en res.data.meta la información de la paginación
                setSolicitudes(res.data.data);
                setPaginacion(res.data.meta || {});
            })
            .catch((err) => {
                console.error("Error cargando solicitudes:", err);
            })
            .finally(() => {
                setCargando(false);
            });
    }, [page]);

    useEffect(() => {
        cargarSolicitudes();
    }, [cargarSolicitudes]);

    return { solicitudes, paginacion, cargando, page, setPage };
};