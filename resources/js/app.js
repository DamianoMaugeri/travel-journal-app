import './bootstrap';
import '~resources/scss/app.scss';
import '~icons/bootstrap-icons.scss';
import * as bootstrap from 'bootstrap';
import.meta.glob([
    '../img/**'
]);


// utilizzo di leaflet
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

// Fix icone marker con Vite (altrimenti non si vedono)
import iconRetinaUrl from 'leaflet/dist/images/marker-icon-2x.png';
import iconUrl       from 'leaflet/dist/images/marker-icon.png';
import shadowUrl     from 'leaflet/dist/images/marker-shadow.png';

delete L.Icon.Default.prototype._getIconUrl; // pulisce eventuali riferimenti vecchi

L.Icon.Default.mergeOptions({
    iconRetinaUrl,
    iconUrl,
    shadowUrl,
});

// (opzionale) Rendi L globale così lo usi facilmente nelle Blade
window.L = L;
