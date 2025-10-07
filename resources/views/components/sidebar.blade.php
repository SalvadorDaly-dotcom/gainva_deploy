<aside x-cloak x-bind:class="sidebarExpanded ? 'w-64' : 'w-20'"  class="bg-green-900 text-white min-h-screen flex"> 
        <aside x-cloak x-bind:class="sidebarExpanded ? 'w-64' : 'w-20'" class="sidebar-bg text-white min-h-screen fixed top-0 left-0 z-50" > 
        

            <div class="flex items-center h-20 border-b border-green-700 px-4"> 
                <img src="{{ asset('assets/images/ico_logo.ico') }}" alt="Logo" class="h-12 flex-shrink-0"> 
                <span x-show="sidebarExpanded" class="text-xl font-semibold whitespace-nowrap ml-3">Clínica Gainva</span> 
                <button @click="sidebarExpanded = !sidebarExpanded" class="ml-auto text-white focus:outline-none"> 
                    <i :class="sidebarExpanded ? 'fas fa-angle-left' : 'fas fa-angle-right'" class="text-lg"></i>
                </button> 
            </div>

    <nav class="flex-1 px-2 py-2 space-y-2">
        <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center px-4 py-2 rounded hover:bg-green-800 transition-colors duration-200 {{ request()->routeIs('dashboard') ? 'bg-green-800' : '' }}">
            <i class="fas fa-home mr-3"></i>
            <span x-show="sidebarExpanded">Dashboard</span>
        </a>
        
        @can('almacen.index')
        <a href="{{ route('almacen.index') }}" wire:navigate class="flex items-center px-4 py-2 rounded hover:bg-green-800 transition-colors duration-200 {{ request()->routeIs('almacen.*') ? 'bg-green-800' : '' }}">
            <i class="fas fa-warehouse mr-3"></i>
            <span x-show="sidebarExpanded">Almacén</span>
        </a>
        @endcan
        
        @can('petitorio.index')
        <a href="{{ route('petitorio.index') }}" wire:navigate class="flex items-center px-4 py-2 rounded hover:bg-green-800 transition-colors duration-200 {{ request()->routeIs('petitorio.*') ? 'bg-green-800' : '' }}">
            <i class="fas fa-file-alt mr-3"></i>
            <span x-show="sidebarExpanded">Petitorio</span>
        </a>
        @endcan

        @can('control_cebado.index')
        <a href="{{ route('control_cebado.index') }}" wire:navigate class="flex items-center px-4 py-2 rounded hover:bg-green-800 transition-colors duration-200 {{ request()->routeIs('control_cebado.*') ? 'bg-green-800' : '' }}">
            <i class="fas fa-clipboard-list mr-3"></i>
            <span x-show="sidebarExpanded">Control Cebado</span>
        </a>
        @endcan

        @can('inventario.index')
        <a href="{{ route('inventario.index') }}" wire:navigate class="flex items-center px-4 py-2 rounded hover:bg-green-800 transition-colors duration-200 {{ request()->routeIs('inventario.*') ? 'bg-green-800' : '' }}">
            <i class="fas fa-box-open mr-3"></i>
            <span x-show="sidebarExpanded">Inventario</span>
        </a>
        @endcan

            <hr></hr>

           @can('users.index')
             <a href="{{ route('users.index') }}" wire:navigate class="flex items-center px-4 py-2 rounded hover:bg-green-800 {{ request()->routeIs('users.*') ? 'bg-green-800' : '' }}">
               <i class="fas fa-users mr-3"></i>
               <span x-show="sidebarExpanded">Usuarios</span>
             </a>
           @endcan

           @can('permisos.index')
              <a href="{{ route('permisos.index') }}" wire:navigate class="flex items-center px-4 py-2 rounded hover:bg-green-800 {{ request()->routeIs('permisos.*') ? 'bg-green-800' : '' }}">
                <i class="fas fa-unlock-alt mr-3"></i>
                <span x-show="sidebarExpanded">Permisos</span>
               </a>
           @endcan

           @can('role.index')
             <a href="{{ route('roles.index') }}" wire:navigate class="flex items-center px-4 py-2 rounded hover:bg-green-800 {{ request()->routeIs('roles.*') ? 'bg-green-800' : '' }}">
                <i class="fas fa-user-tag mr-3"></i>
                <span x-show="sidebarExpanded">Roles</span>
             </a>
           @endcan
           </nav>
    </div>
</aside>
</aside>
<style>
    .sidebar-bg {
        background-image: url('/assets/images/sidebar-bg-dark.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-color: rgba(33, 223, 166, 0.95); /* verde semitransparente */
        background-blend-mode: multiply;
    }
</style>












