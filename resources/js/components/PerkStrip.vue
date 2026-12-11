<template>
    <ol
        class="perk-strip"
        :class="{ 'is-row': row }"
        :aria-label="`Equipped perks, ${perks.length} of ${totalSlots}`"
    >
        <li class="perk-strip__cap" aria-hidden="true">
            <svg class="perk-strip__star" viewBox="0 0 24 24">
                <path
                    d="M12 2l2.9 6.9 7.1.6-5.4 4.7 1.7 7.3L12 17.6l-6.3 3.9 1.7-7.3L2 9.5l7.1-.6z"
                />
            </svg>
        </li>
        <template v-for="(group, groupIndex) in groups" :key="group.type">
            <li
                v-if="groupIndex > 0"
                class="perk-strip__divider"
                aria-hidden="true"
            ></li>
            <li
                v-for="(perk, slot) in group.slots"
                :key="`${group.type}-${slot}`"
            >
                <template v-if="perk">
                    <button
                        v-if="removable"
                        type="button"
                        class="perk-badge is-equipped"
                        :class="{ 'is-active': group.type === 'active' }"
                        :title="`Remove ${perk.name}`"
                        :aria-label="`Remove ${perk.name}`"
                        @click="$emit('remove', perk)"
                        @mouseenter="$emit('inspect', perk)"
                        @focus="$emit('inspect', perk)"
                    >
                        <img :src="perk.icon" alt="" />
                    </button>
                    <span
                        v-else
                        class="perk-badge is-equipped"
                        :class="{ 'is-active': group.type === 'active' }"
                        :title="perk.name"
                        ><img :src="perk.icon" alt=""
                    /></span>
                    <span class="perk-strip__copy">
                        <strong>{{ perk.name }}</strong>
                        <small class="perk-strip__type">{{ group.type }}</small>
                    </span>
                </template>
                <template v-else>
                    <span
                        class="perk-badge is-empty"
                        :class="{ 'is-active': group.type === 'active' }"
                        :title="`Empty ${group.type} slot`"
                    ></span>
                    <span class="perk-strip__open"
                        >Empty {{ group.type }} slot</span
                    >
                </template>
            </li>
        </template>
    </ol>
</template>

<script setup>
import { computed } from "vue";

/**
 * The equipped perks as the in-game perk column: a star cap, then each type's
 * slots (filled or empty) with a divider between types. `row` lays it out
 * sideways with tiles only; `removable` makes equipped tiles remove buttons.
 */
const props = defineProps({
    perks: { type: Array, required: true },
    limits: { type: Object, required: true },
    row: { type: Boolean, default: false },
    removable: { type: Boolean, default: false },
});
defineEmits(["remove", "inspect"]);

const groups = computed(() =>
    Object.entries(props.limits).map(([type, limit]) => {
        const equipped = props.perks.filter((perk) => perk.type === type);

        return {
            type,
            slots: Array.from({ length: limit }, (_, slot) => equipped[slot]),
        };
    })
);

const totalSlots = computed(() =>
    Object.values(props.limits).reduce((sum, limit) => sum + limit, 0)
);
</script>
