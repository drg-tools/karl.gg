<template>
    <section class="compact-card compact-perks" aria-label="Perks">
        <header class="compact-slot-head">
            <div>
                <span class="compact-label"
                    >Perks<span class="new-badge">New</span></span
                >
                <strong>{{ summary || "No perks" }}</strong>
            </div>
            <button
                v-if="selectedIds.length"
                type="button"
                class="text-action compact-clear"
                @click="$emit('clear')"
            >
                Clear
            </button>
        </header>
        <div
            v-for="group in groups"
            :key="group.type"
            class="compact-perk-group"
            role="group"
            :aria-label="`${group.label} perks, ${group.equipped} of ${
                limits[group.type]
            } equipped`"
        >
            <span class="compact-muted compact-perk-count"
                >{{ group.label }} {{ group.equipped }}/{{
                    limits[group.type]
                }}</span
            >
            <div class="compact-perk-picks">
                <button
                    v-for="perk in group.perks"
                    :key="perk.id"
                    type="button"
                    class="compact-choice compact-perk"
                    :class="{
                        'is-unavailable':
                            group.full && !selectedIds.includes(perk.id),
                    }"
                    :aria-pressed="selectedIds.includes(perk.id)"
                    :aria-label="perk.name"
                    @click="toggle(perk, group)"
                    @mouseenter="keepTipOnScreen"
                    @focus="keepTipOnScreen"
                >
                    <span
                        class="perk-badge"
                        :class="{
                            'is-equipped': selectedIds.includes(perk.id),
                            'is-active': perk.type === 'active',
                        }"
                        aria-hidden="true"
                        ><img :src="perk.icon" alt=""
                    /></span>
                    <span class="compact-tip" role="tooltip"
                        ><strong>{{ perk.name }}</strong
                        ><small>{{
                            selectedIds.includes(perk.id)
                                ? `Equipped · ${perk.type}`
                                : perk.type
                        }}</small
                        ><span>{{ perk.description }}</span></span
                    >
                </button>
            </div>
        </div>
        <p v-if="notice" class="field-error" role="status">{{ notice }}</p>
    </section>
</template>

<script setup>
import { computed, ref } from "vue";
import { keepTipOnScreen } from "../compactTip.js";

const props = defineProps({
    perks: { type: Array, required: true },
    selectedIds: { type: Array, required: true },
    limits: { type: Object, required: true },
    summary: { type: String, default: "" },
});
const emit = defineEmits(["toggle", "clear"]);

const labels = { passive: "Passive", active: "Active" };
const notice = ref("");

const groups = computed(() =>
    Object.keys(props.limits).map((type) => {
        const equipped = props.perks.filter(
            (perk) => perk.type === type && props.selectedIds.includes(perk.id)
        ).length;

        return {
            type,
            label: labels[type] || type,
            perks: props.perks.filter((perk) => perk.type === type),
            equipped,
            full: equipped >= props.limits[type],
        };
    })
);

function toggle(perk, group) {
    if (!props.selectedIds.includes(perk.id) && group.full) {
        notice.value = `All ${props.limits[perk.type]} ${
            perk.type
        } slots are full. Remove one first.`;
        return;
    }
    notice.value = "";
    emit("toggle", perk);
}
</script>
