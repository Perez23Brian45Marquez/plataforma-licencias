import { useState, useEffect, useCallback } from 'react';
import { getJustificativos } from '../api/JustificativosApi';

export const useJustificativos = (pageInicial = 1) => {
    const [justificativos, setJustificativos] = useState([]);
    const [paginacion, setPaginacion] = useState({});
    const [cargando, setCargando] = useState(true);
    const [page, setPage] = useState(pageInicial);

    const cargar = useCallback(() => {
        setCargando(true);
        getJustificativos(page)
            .then((res) => {
                setJustificativos(res.data.data);
                setPaginacion(res.data.meta || {});
            })
            .finally(() => setCargando(false));
    }, [page]);

    useEffect(() => { cargar(); }, [cargar]);

    return { justificativos, paginacion, cargando, page, setPage };
};