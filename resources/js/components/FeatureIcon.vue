<script setup lang="ts">
import { computed, type Component } from "vue";
import {
    Bath,
    BedDouble,
    Briefcase,
    Building2,
    Car,
    CircleDot,
    Dog,
    Dumbbell,
    Fence,
    Flame,
    Ruler,
    ShieldCheck,
    Snowflake,
    Sofa,
    Sparkles,
    Store,
    Sun,
    Trees,
    Utensils,
    Warehouse,
    WashingMachine,
    Waves,
    Wifi,
} from "@lucide/vue";

// Keys must match config/feature-icons.php.
const icons: Record<string, Component> = {
    "bed-double": BedDouble,
    bath: Bath,
    car: Car,
    ruler: Ruler,
    sofa: Sofa,
    utensils: Utensils,
    waves: Waves,
    trees: Trees,
    flame: Flame,
    fence: Fence,
    "washing-machine": WashingMachine,
    snowflake: Snowflake,
    sun: Sun,
    wifi: Wifi,
    warehouse: Warehouse,
    "building-2": Building2,
    briefcase: Briefcase,
    store: Store,
    dog: Dog,
    "shield-check": ShieldCheck,
    dumbbell: Dumbbell,
    sparkles: Sparkles,
    "circle-dot": CircleDot,
};

const props = defineProps<{
    name?: string | null;
}>();

const icon = computed(() => (props.name && icons[props.name]) || CircleDot);
</script>

<template>
    <component :is="icon" />
</template>
