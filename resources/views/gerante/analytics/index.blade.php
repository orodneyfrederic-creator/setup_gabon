@extends('layouts.app')

@push('scripts')
    {{-- Graphiques Bklit UI (React), montés sur les éléments [data-graphique] --}}
    @vite('resources/js/statistiques.tsx')
@endpush

@php
    $evolution = ['dates' => $datesIso, 'caisse' => $salesPosData, 'enLigne' => $salesOnlineData];
    $canaux = ['Caisse' => $caPos, 'En ligne' => $caOnline, 'Factures' => $totalFacturesPayees];
    arsort($canaux);
    $canalPrincipal = $caTotal > 0 ? array_key_first($canaux) : null;
@endphp

@section('content')

    {{-- HEADER DE LA PAGE --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-xl bg-blue-700 text-white flex items-center justify-center shadow-md">
                    <i class="fa-solid fa-chart-line text-lg"></i>
                </div>
                <span>Statistiques</span>
            </h1>
            <p class="text-sm text-slate-500 mt-0.5">Ventes en caisse, commandes en ligne et factures sur la période choisie.</p>
        </div>

        {{-- FILTRE PÉRIODE --}}
        <form method="GET" action="{{ route('gerante.analytics.index') }}" class="flex items-center gap-2">
            <div class="inline-flex bg-white p-1 rounded-2xl border border-slate-200 shadow-xs text-xs font-bold text-slate-600">
                <button type="submit" name="period" value="7" class="px-3 py-1.5 rounded-xl transition-all {{ $period == '7' ? 'bg-blue-700 text-white shadow-sm' : 'hover:text-slate-900' }}">
                    7 jours
                </button>
                <button type="submit" name="period" value="30" class="px-3 py-1.5 rounded-xl transition-all {{ $period == '30' ? 'bg-blue-700 text-white shadow-sm' : 'hover:text-slate-900' }}">
                    30 jours
                </button>
                <button type="submit" name="period" value="90" class="px-3 py-1.5 rounded-xl transition-all {{ $period == '90' ? 'bg-blue-700 text-white shadow-sm' : 'hover:text-slate-900' }}">
                    90 jours
                </button>
            </div>
        </form>
    </div>

    {{-- CARTE STATISTIQUES --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        
        <!-- CA Total -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Chiffre d'Affaires</p>
                    <p class="text-2xl font-black text-slate-900 mt-1">{{ number_format($caTotal, 0, ',', ' ') }} <span class="text-xs text-emerald-600">FCFA</span></p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
            <p class="mt-3 text-[11px] text-slate-500">Cumul sur la période</p>
            <div class="mt-1 -mx-1" data-graphique="tendance" data-valeurs='@json($evolution)' aria-label="Tendance du chiffre d'affaires jour par jour"></div>
            <dl class="mt-3 grid grid-cols-3 gap-2 text-[11px] border-t border-slate-100 pt-2">
                <div>
                    <dt class="text-slate-500">Caisse</dt>
                    <dd class="chiffres font-bold text-slate-900 whitespace-nowrap">{{ number_format($caPos, 0, ',', ' ') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">En ligne</dt>
                    <dd class="chiffres font-bold text-slate-900 whitespace-nowrap">{{ number_format($caOnline, 0, ',', ' ') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Factures</dt>
                    <dd class="chiffres font-bold text-slate-900 whitespace-nowrap">{{ number_format($totalFacturesPayees, 0, ',', ' ') }}</dd>
                </div>
            </dl>
        </div>

        <!-- Ventes Boutique -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Ventes Caisse (POS)</p>
                    <p class="text-2xl font-black text-slate-900 mt-1">{{ $nbVentesPos }} <span class="text-xs text-slate-400 font-semibold">tickets</span></p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-cash-register"></i>
                </div>
            </div>
            <div class="mt-3 text-[11px] text-slate-500 font-semibold border-t border-slate-100 pt-2">
                Panier moyen : <span class="font-bold text-blue-600">{{ number_format($panierMoyenPos, 0, ',', ' ') }} FCFA</span>
            </div>
        </div>

        <!-- Devis Générés -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Devis Créés</p>
                    <p class="text-2xl font-black text-slate-900 mt-1">{{ $totalDevis }} <span class="text-xs text-slate-400 font-semibold">propositions</span></p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-file-invoice"></i>
                </div>
            </div>
            <div class="mt-3 text-[11px] text-slate-500 font-semibold border-t border-slate-100 pt-2">
                Factures réglées : <span class="font-bold text-amber-600">{{ number_format($totalFacturesPayees, 0, ',', ' ') }} FCFA</span>
            </div>
        </div>

        <!-- Conversion & Performance -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Canal Principal</p>
                    <p class="text-xl font-black text-emerald-700 mt-1">{{ $canalPrincipal ?? 'Aucune vente' }}</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-store"></i>
                </div>
            </div>
            <div class="mt-3 text-[11px] text-slate-500 font-semibold border-t border-slate-100 pt-2">
                @if($canalPrincipal)
                    {{ round($canaux[$canalPrincipal] / $caTotal * 100) }} % du chiffre d'affaires de la période
                @else
                    Aucun encaissement sur la période
                @endif
            </div>
        </div>

    </div>

    {{-- GRAPHIQUES PRINCIPAUX (Bklit UI) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        {{-- Graphique Évolution du Chiffre d'Affaires --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="font-black text-slate-800 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-chart-column text-blue-700"></i>
                        Évolution des ventes
                    </h2>
                    <p class="text-[11px] text-slate-400">Caisse et commandes en ligne confirmées, sur les {{ $period }} derniers jours (FCFA)</p>
                </div>
            </div>

            @if(array_sum($salesPosData) + array_sum($salesOnlineData) > 0)
                <div class="w-full min-h-72" data-graphique="evolution" data-valeurs='@json($evolution)'></div>
            @else
                <p class="h-72 flex items-center justify-center text-center text-sm text-slate-500">Aucune vente sur la période.</p>
            @endif
        </div>

        {{-- Graphique Donut : Répartition des modes de paiement --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between">
            <div class="mb-4">
                <h2 class="font-black text-slate-800 text-sm flex items-center gap-2">
                    <i class="fa-solid fa-chart-pie text-blue-700"></i>
                    Modes de paiement (POS)
                </h2>
                <p class="text-[11px] text-slate-400">Ventilation par méthode de règlement</p>
            </div>

            @if(count($paymentData) > 0)
                <div class="w-full min-h-72" data-graphique="paiements" data-valeurs='@json(['libelles' => $paymentLabels, 'valeurs' => $paymentData])'></div>
            @else
                <p class="h-72 flex items-center justify-center text-center text-sm text-slate-500">Aucune vente en caisse sur la période.</p>
            @endif
        </div>

    </div>

    {{-- DEUXIÈME RANGÉE DE GRAPHIQUES & TABLEAUX --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Ventes par Catégories --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <div class="mb-4">
                <h2 class="font-black text-slate-800 text-sm flex items-center gap-2">
                    <i class="fa-solid fa-chart-bar text-blue-700"></i>
                    Ventes par catégorie
                </h2>
                <p class="text-[11px] text-slate-400">Chiffre d'affaires en caisse par catégorie</p>
            </div>

            @if(count($catData) > 0)
                <div class="w-full min-h-64" data-graphique="categories" data-valeurs='@json(['libelles' => $catLabels, 'valeurs' => array_map('floatval', $catData)])'></div>
            @else
                <p class="h-64 flex items-center justify-center text-center text-sm text-slate-500">Aucune vente en caisse sur la période.</p>
            @endif
        </div>

        {{-- Top Produit Vendu --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
                <div>
                    <h2 class="font-black text-slate-800 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-trophy text-amber-500"></i>
                        Top 5 Produits Vendus (Boutique POS)
                    </h2>
                    <p class="text-[11px] text-slate-400">Classement par volume de ventes</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[11px] font-bold text-slate-400 border-b border-slate-100">
                            <th class="pb-2">Produit</th>
                            <th class="pb-2 text-center">Quantité vendue</th>
                            <th class="pb-2 text-right">Chiffre réalisé</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($topProduits as $index => $item)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-3 font-semibold text-slate-800 flex items-center gap-2.5">
                                    <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-600 font-black text-[11px] flex items-center justify-center">
                                        #{{ $index + 1 }}
                                    </span>
                                    <span>{{ $item->designation }}</span>
                                </td>
                                <td class="py-3 text-center">
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold text-xs">
                                        {{ $item->total_qty }} unité(s)
                                    </span>
                                </td>
                                <td class="py-3 text-right font-black text-slate-900">
                                    {{ number_format($item->total_ca, 0, ',', ' ') }} FCFA
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-6 text-center text-slate-400 text-xs">
                                    Aucune donnée de vente sur la période.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>


@endsection
