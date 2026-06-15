import type { RouteDefinition, RouteFormDefinition } from '@/wayfinder';

type FormRouteDefinition<TMethod extends 'post' | 'put' | 'patch' | 'delete'> =
    RouteDefinition<TMethod>;

export function routeForm<TMethod extends 'post' | 'put' | 'patch' | 'delete'>(
    route: FormRouteDefinition<TMethod>,
): RouteFormDefinition<TMethod> {
    return {
        action: route.url,
        method: route.method,
    };
}
