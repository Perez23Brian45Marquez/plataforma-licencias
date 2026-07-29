import { useState, useEffect, useCallback } from 'react';
import { getHistoriales } from '../api/HistorialApi';

export const useHistorial = (pageInicial = 1) => {
    const [historiales, setHistoriales] = useState([]);
    const [paginacion, setPaginacion] = useState({});
    const [cargando, setCargando] = useState(true);
    const [page, setPage] = useState(pageInicial);

    const cargar = useCallback(() => {
        setCargando(true);
        getHistoriales(page)
            .then((res) => {
                setHistoriales(res.data.data);
                setPaginacion(res.data.meta || {});
            })
            .finally(() => setCargando(false));
    }, [page]);

    useEffect(() => { cargar(); }, [cargar]);

    return { historiales, paginacion, cargando, page, setPage };
};