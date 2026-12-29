import './styles.css';
import { definePterodactylExtension } from '@pterodactyl/sdk';
import { useHasRole } from './api';
import { Bar, Power } from './Bar';
import { named } from './named';

export default definePterodactylExtension({
    setup({ screens, slots }) {
        screens.register('desk', named(() => import('./desk/Desk')), { visible: useHasRole });
        screens.register('admin', named(() => import('./admin/Admin')));
        slots.register('nav.items.before', Bar);
        slots.register('server.console.power.before', Power);
    },
});
