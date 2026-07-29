import React from 'react';
import { useJustificativos } from '../hooks/useJustificativos';

export default function ListaJustificativos() {
    const { justificativos, paginacion, cargando, page, setPage } = useJustificativos(1);

    if (cargando) return <div>Cargando archivos justificativos...</div>;

    return (
        <div style={{ padding: '20px' }}>
            <h2>Archivos Justificativos Adjuntos</h2>
            <table border="1" cellPadding="8" style={{ width: '100%', borderCollapse: 'collapse', borderColor: '#ccc' }}>
                <thead style={{ backgroundColor: '#e0e0e0' }}>
                    <tr>
                        <th>ID</th>
                        <th>ID Solicitud</th>
                        <th>Nombre Archivo</th>
                        <th>Tamaño</th>
                    </tr>
                </thead>
                <tbody>
                    {justificativos.map((item) => (
                        <tr key={item.id}>
                            <td>{item.id}</td>
                            <td>Solicitud #{item.solicitud_id}</td>
                            <td>{item.nombre_archivo}</td>
                            <td>{item.tamano}</td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}