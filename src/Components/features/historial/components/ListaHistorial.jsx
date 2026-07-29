import React from 'react';
import { useHistorial } from '../hooks/useHistorial';

export default function ListaHistorial() {
    const { historiales, paginacion, cargando, page, setPage } = useHistorial(1);

    if (cargando) return <div>Cargando historial de cambios...</div>;

    return (
        <div style={{ padding: '20px' }}>
            <h2>Historial de Cambios de Estado</h2>
            <table border="1" cellPadding="8" style={{ width: '100%', borderCollapse: 'collapse', borderColor: '#ccc' }}>
                <thead style={{ backgroundColor: '#e0e0e0' }}>
                    <tr>
                        <th>ID</th>
                        <th>ID Solicitud</th>
                        <th>Usuario Responsable</th>
                        <th>Estado Anterior</th>
                        <th>Estado Nuevo</th>
                        <th>Fecha Registro</th>
                    </tr>
                </thead>
                <tbody>
                    {historiales.map((item) => (
                        <tr key={item.id}>
                            <td>{item.id}</td>
                            <td>Solicitud #{item.solicitud_id}</td>
                            <td>{item.usuario}</td>
                            <td>{item.estado_anterior}</td>
                            <td>{item.estado_nuevo}</td>
                            <td>{item.created_at}</td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}