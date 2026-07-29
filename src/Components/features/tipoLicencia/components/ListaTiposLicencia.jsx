import React from 'react';
import { useTiposLicencia } from '../hooks/useTiposLicencia';

export default function ListaTiposLicencia() {
    const { tipos, paginacion, cargando, page, setPage } = useTiposLicencia(1);

    if (cargando) return <div>Cargando tipos de licencia...</div>;

    return (
        <div style={{ padding: '20px' }}>
            <h2>Tipos de Licencia Disponibles</h2>
            <table border="1" cellPadding="8" style={{ width: '100%', borderCollapse: 'collapse', borderColor: '#ccc' }}>
                <thead style={{ backgroundColor: '#e0e0e0' }}>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Días Estimados</th>
                        <th>Activo</th>
                    </tr>
                </thead>
                <tbody>
                    {tipos.map((item) => (
                        <tr key={item.id}>
                            <td>{item.id}</td>
                            <td>{item.nombre}</td>
                            <td>{item.descripcion}</td>
                            <td>{item.dias_estimados} días</td>
                            <td>{item.activo}</td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}