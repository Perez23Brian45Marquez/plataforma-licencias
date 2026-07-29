import { useState, useEffect, useCallback } from 'react';
import { getTiposLicencia } from '../api/TiposLicenciaApi';

export const useTiposLicencia = (pageInicial = 1) => {
    const [tipos, setTipos] = useState([]);
    const [paginacion, setPaginacion] = useState({});
    const [cargando, setCargando] = useState(true);
    const [page, setPage] = useState(pageInicial);

    const cargarTipos = useCallback(() => {
        setCargando(true);
        getTiposLicencia(page)
            .then((res) => {
                setTipos(res.data.data);
                setPaginacion(res.data.meta || {});
            })
            .finally(() => setCargando(false));
    }, [page]);

    useEffect(() => { cargarTipos(); }, [cargarTipos]);

    return { tipos, paginacion, cargando, page, setPage };
};