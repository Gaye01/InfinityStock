<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tableau de Bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mt-4 grid grid-cols-12 gap-4 md:mt-6 md:gap-6 2xl:mt-7.5 2xl:gap-7.5">
                <!-- ====== Début du Graphique -->
                <div class="col-span-12 rounded-sm border border-gray-200 bg-white px-5 pt-7.5 pb-5 shadow-md dark:border-gray-800 dark:bg-gray-900 sm:px-7.5">
                    <div class="flex flex-wrap items-start justify-between gap-3 sm:flex-nowrap">
                        <div class="flex w-full flex-wrap gap-3 sm:gap-5">
                            <div class="flex min-w-47.5">
                                <span class="mt-1 mr-2 flex h-4 w-full max-w-4 items-center justify-center rounded-full border border-brand-500">
                                    <span class="block h-2.5 w-full max-w-2.5 rounded-full bg-brand-500"></span>
                                </span>
                                <div class="w-full">
                                    <p class="font-semibold text-brand-500">Exemple de Graphique</p>
                                    <p class="text-sm font-medium">Ventes par mois (données statiques)</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div id="dashboardChart" class="-ml-5"></div>
                    </div>
                </div>
                <!-- ====== Fin du Graphique -->
            </div>
        </div>
    </div>
</x-app-layout>