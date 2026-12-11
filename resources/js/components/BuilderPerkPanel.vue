<template>
    <section class="perk-panel">
        <div class="section-heading">
            <div>
                <p class="terminal-label">
                    Step 05 of 06
                    <template v-if="className"> · {{ className }}</template>
                </p>
                <h2>Perks</h2>
            </div>
            <span class="section-hint"
                >Optional. Perks stay if you switch class.</span
            >
        </div>

        <div class="perk-slots">
            <PerkStrip
                :perks="equipped"
                :limits="limits"
                row
                removable
                @remove="toggle"
                @inspect="inspected = $event"
            />
            <span class="perk-slot-counts">
                <span v-for="group in groups" :key="group.type"
                    ><b>{{ group.equipped.length }}</b> of
                    {{ limits[group.type] }} {{ group.type }}</span
                >
            </span>
            <button
                v-if="selectedIds.length"
                type="button"
                class="text-action perk-clear"
                @click="$emit('clear')"
            >
                Remove all perks
            </button>
        </div>

        <div class="perk-layout">
            <div class="perk-locker">
                <div
                    v-for="group in groups"
                    :key="group.type"
                    class="perk-group"
                    role="group"
                    :aria-label="`${group.label} perks`"
                >
                    <div class="subsection-heading">
                        <h3>{{ group.label }}</h3>
                        <span class="perk-count"
                            >{{ group.perks.length }} perks ·
                            {{ limits[group.type] }} slots</span
                        >
                    </div>
                    <div class="perk-grid">
                        <button
                            v-for="perk in group.perks"
                            :key="perk.id"
                            type="button"
                            class="perk-choice"
                            :class="{
                                'is-unavailable':
                                    group.full &&
                                    !selectedIds.includes(perk.id),
                            }"
                            :aria-pressed="selectedIds.includes(perk.id)"
                            @click="toggle(perk)"
                            @mouseenter="inspected = perk"
                            @focus="inspected = perk"
                        >
                            <span
                                class="perk-badge"
                                :class="{
                                    'is-equipped': selectedIds.includes(
                                        perk.id
                                    ),
                                    'is-active': perk.type === 'active',
                                }"
                                ><img :src="perk.icon" alt=""
                            /></span>
                            <span class="perk-choice__name">{{
                                perk.name
                            }}</span>
                        </button>
                    </div>
                </div>
                <p class="perk-notice" role="status">{{ notice }}</p>
            </div>

            <aside v-if="inspected" class="perk-inspector" aria-live="polite">
                <span
                    class="perk-badge"
                    :class="{
                        'is-equipped': true,
                        'is-active': inspected.type === 'active',
                    }"
                    ><img :src="inspected.icon" alt=""
                /></span>
                <span class="inspection-key">{{
                    selectedIds.includes(inspected.id)
                        ? `Equipped · ${inspected.type}`
                        : inspected.type
                }}</span>
                <strong>{{ inspected.name }}</strong>
                <p>{{ inspected.description }}</p>
                <p class="upgrade-help">
                    Karl.gg shows every perk at its highest rank.
                </p>
            </aside>
        </div>
    </section>
</template>

<script setup>
import { computed, ref } from "vue";
import PerkStrip from "./PerkStrip.vue";

const props = defineProps({
    perks: { type: Array, required: true },
    selectedIds: { type: Array, required: true },
    limits: { type: Object, required: true },
    className: { type: String, default: "" },
});
const emit = defineEmits(["toggle", "clear"]);

const labels = { passive: "Passive", active: "Active" };

/** Equipped perks in the order they were picked. */
const equipped = computed(() =>
    props.selectedIds
        .map((id) => props.perks.find((perk) => perk.id === id))
        .filter(Boolean)
);

/** Passive then active, each with its perks, what's equipped, and whether it's full. */
const groups = computed(() =>
    Object.keys(props.limits).map((type) => {
        const equippedOfType = equipped.value.filter(
            (perk) => perk.type === type
        );

        return {
            type,
            label: labels[type] || type,
            perks: props.perks.filter((perk) => perk.type === type),
            equipped: equippedOfType,
            full: equippedOfType.length >= props.limits[type],
        };
    })
);

const inspected = ref(equipped.value[0] || props.perks[0] || null);
const notice = ref("");

function toggle(perk) {
    const group = groups.value.find((group) => group.type === perk.type);
    if (!props.selectedIds.includes(perk.id) && group?.full) {
        notice.value = `All ${props.limits[perk.type]} ${
            perk.type
        } slots are full. Remove one first.`;
        return;
    }
    notice.value = "";
    emit("toggle", perk);
}
</script>
