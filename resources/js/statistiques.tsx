/**
 * Graphiques de la page Statistiques (espace gérante), construits avec Bklit UI (bklit.com, licence MIT).
 * Chaque graphique se monte sur un élément [data-graphique] dont l'attribut data-valeurs contient les données en JSON.
 */
import { StrictMode, useState } from "react";
import { createRoot } from "react-dom/client";
import { Bar } from "@/components/charts/bar";
import { BarChart } from "@/components/charts/bar-chart";
import { BarXAxis } from "@/components/charts/bar-x-axis";
import { BarYAxis } from "@/components/charts/bar-y-axis";
import { Grid } from "@/components/charts/grid";
import { PieCenter } from "@/components/charts/pie-center";
import { PieChart } from "@/components/charts/pie-chart";
import { PieSlice } from "@/components/charts/pie-slice";
import { AreaSparkline } from "@/components/charts/sparkline";
import { ChartTooltip } from "@/components/charts/tooltip";

const PALETTE = ["#283888", "#1c9150", "#e0ad06", "#6578c2", "#9299ad"];
const fcfa = (valeur: number) => `${new Intl.NumberFormat("fr-FR").format(Math.round(valeur))} FCFA`;

interface Evolution {
    dates: string[];
    caisse: number[];
    enLigne: number[];
}

interface Repartition {
    libelles: string[];
    valeurs: number[];
}

function Legende({ elements }: { elements: { libelle: string; couleur: string; valeur?: string }[] }) {
    return (
        <ul className="flex flex-wrap gap-x-4 gap-y-1.5 text-xs text-slate-600">
            {elements.map((element) => (
                <li className="flex items-center gap-1.5" key={element.libelle}>
                    <span className="size-2.5 shrink-0 rounded-full" style={{ background: element.couleur }} />
                    <span>{element.libelle}</span>
                    {element.valeur && <span className="chiffres font-semibold text-slate-900">{element.valeur}</span>}
                </li>
            ))}
        </ul>
    );
}

/** Regroupe les ventes par jour (7 et 30 jours) ou par semaine (90 jours) : des barres lisibles même quand les ventes sont espacées. */
function regrouperParPeriode({ dates, caisse, enLigne }: Evolution) {
    const parSemaine = dates.length > 31;
    const jour = new Intl.DateTimeFormat("fr-FR", { day: "numeric", month: "short" });
    const groupes: { periode: string; detail: string; caisse: number; enLigne: number }[] = [];

    dates.forEach((dateIso, index) => {
        const date = new Date(`${dateIso}T12:00:00`);
        if (!parSemaine || index % 7 === 0) {
            groupes.push({
                periode: dates.length <= 7 ? new Intl.DateTimeFormat("fr-FR", { weekday: "short", day: "numeric" }).format(date) : jour.format(date),
                detail: parSemaine ? `Semaine du ${jour.format(date)}` : new Intl.DateTimeFormat("fr-FR", { weekday: "long", day: "numeric", month: "long" }).format(date),
                caisse: 0,
                enLigne: 0,
            });
        }
        const groupe = groupes[groupes.length - 1];
        groupe.caisse += caisse[index] ?? 0;
        groupe.enLigne += enLigne[index] ?? 0;
    });

    return { groupes, parSemaine };
}

function GraphiqueEvolution(evolution: Evolution) {
    const { groupes, parSemaine } = regrouperParPeriode(evolution);
    const totalCaisse = evolution.caisse.reduce((a, b) => a + b, 0);
    const totalEnLigne = evolution.enLigne.reduce((a, b) => a + b, 0);

    return (
        <div className="flex flex-col gap-4">
            <div className="flex flex-wrap items-end justify-between gap-3">
                <Legende
                    elements={[
                        { libelle: "Caisse", couleur: PALETTE[0], valeur: fcfa(totalCaisse) },
                        { libelle: "En ligne", couleur: PALETTE[1], valeur: fcfa(totalEnLigne) },
                    ]}
                />
                <span className="text-[11px] text-slate-500">{parSemaine ? "Une barre par semaine" : "Une barre par jour"}</span>
            </div>
            <BarChart aspectRatio="5 / 2" barGap={groupes.length > 15 ? 0.3 : 0.45} data={groupes} margin={{ top: 12, right: 8, bottom: 36, left: 8 }} stacked stackGap={2} xDataKey="periode">
                <Grid horizontal numTicksRows={4} />
                <Bar dataKey="caisse" fill={PALETTE[0]} lineCap={4} />
                <Bar dataKey="enLigne" fill={PALETTE[1]} lineCap={4} />
                <BarXAxis maxLabels={groupes.length > 15 ? 8 : groupes.length} />
                <ChartTooltip
                    rows={(point) => [
                        { color: PALETTE[0], label: "Caisse", value: fcfa(Number(point.caisse)) },
                        { color: PALETTE[1], label: "En ligne", value: fcfa(Number(point.enLigne)) },
                    ]}
                />
            </BarChart>
        </div>
    );
}

function GraphiquePaiements({ libelles, valeurs }: Repartition) {
    const [survol, setSurvol] = useState<number | null>(null);
    const total = valeurs.reduce((a, b) => a + b, 0);
    const donnees = libelles.map((libelle, index) => ({ label: libelle, value: valeurs[index], color: PALETTE[index % PALETTE.length] }));

    return (
        <div className="flex flex-col items-center gap-4">
            <PieChart cornerRadius={4} data={donnees} hoveredIndex={survol} innerRadius={78} onHoverChange={setSurvol} padAngle={0.02} size={230}>
                {donnees.map((donnee, index) => (
                    <PieSlice color={donnee.color} hoverEffect="grow" index={index} key={donnee.label} />
                ))}
                <PieCenter defaultLabel="FCFA encaissés" formatOptions={{ notation: "compact", maximumFractionDigits: 2 }} />
            </PieChart>
            <Legende
                elements={donnees.map((donnee) => ({
                    libelle: donnee.label,
                    couleur: donnee.color,
                    valeur: `${Math.round((donnee.value / total) * 100)} %`,
                }))}
            />
        </div>
    );
}

const fcfaCourt = (valeur: number) =>
    valeur >= 1_000_000 ? `${(valeur / 1_000_000).toLocaleString("fr-FR", { maximumFractionDigits: 1 })} M` : `${Math.round(valeur / 1000).toLocaleString("fr-FR")} k`;

function GraphiqueCategories({ libelles, valeurs }: Repartition) {
    const donnees = libelles.map((libelle, index) => ({ categorie: libelle, total: valeurs[index] }));

    return (
        <BarChart
            aspectRatio={donnees.length > 3 ? "4 / 3" : "2 / 1"}
            barWidth={26}
            data={donnees}
            margin={{ top: 4, right: 12, bottom: 4, left: 128 }}
            orientation="horizontal"
            xDataKey="categorie"
        >
            <Bar dataKey="total" fill={PALETTE[0]} lineCap={6} showValue valueLabelFormatter={fcfaCourt} />
            <BarYAxis showAllLabels />
            <ChartTooltip rows={(point) => [{ color: PALETTE[0], label: "Chiffre d'affaires", value: fcfa(Number(point.total)) }]} />
        </BarChart>
    );
}

/** Cumul du chiffre d'affaires sur la période : une courbe qui monte, plus parlante que des pics isolés. */
function TendanceChiffreAffaires({ dates, caisse, enLigne }: Evolution) {
    let cumul = 0;
    const donnees = dates.map((date, index) => {
        cumul += (caisse[index] ?? 0) + (enLigne[index] ?? 0);
        return { date, total: cumul };
    });

    return <AreaSparkline animate={false} color={PALETTE[0]} crosshair="gradient" curve="monotone" data={donnees} dataKey="total" fillOpacity={0.3} height={56} padding={2} strokeWidth={2} />;
}

const GRAPHIQUES: Record<string, (valeurs: never) => React.ReactElement> = {
    evolution: GraphiqueEvolution,
    paiements: GraphiquePaiements,
    categories: GraphiqueCategories,
    tendance: TendanceChiffreAffaires,
};

document.querySelectorAll<HTMLElement>("[data-graphique]").forEach((element) => {
    const Graphique = GRAPHIQUES[element.dataset.graphique ?? ""];
    if (!Graphique) {
        return;
    }
    const valeurs = JSON.parse(element.dataset.valeurs ?? "{}");
    element.classList.add("bklit-graphique");
    createRoot(element).render(
        <StrictMode>
            <Graphique {...(valeurs as never)} />
        </StrictMode>
    );
});
