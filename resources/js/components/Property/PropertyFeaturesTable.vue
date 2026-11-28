<script setup lang="ts">
import { Pencil, Trash2 } from "@lucide/vue";
import FeatureIcon from "@/components/FeatureIcon.vue";
import { Button } from "@/components/ui/button";
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from "@/components/ui/table";

import type { PropertyFeatureType } from "@/types/propertyFeature";

const props = defineProps<{
    features: Array<{ id?: number; property_feature_id: number; quantity?: number }>;
    propertyFeatures: PropertyFeatureType[];
}>();

const emit = defineEmits<{
    (e: "edit", index: number): void;
    (e: "remove", index: number): void;
}>();

const featureName = (id: number) =>
    props.propertyFeatures.find((f) => f.id === id)?.name ?? String(id);

const featureIcon = (id: number) =>
    props.propertyFeatures.find((f) => f.id === id)?.icon ?? null;
</script>

<template>
    <Table>
        <TableHeader>
            <TableRow>
                <TableHead>Característica</TableHead>
                <TableHead class="text-right">Cantidad</TableHead>
                <TableHead class="text-right">Acciones</TableHead>
            </TableRow>
        </TableHeader>
        <TableBody>
            <TableRow v-for="(feature, index) in features" :key="feature.id ?? feature.property_feature_id">
                <TableCell>
                    <div class="flex items-center gap-2">
                        <FeatureIcon
                            :name="featureIcon(feature.property_feature_id)"
                            class="size-4 text-muted-foreground"
                        />
                        <span>{{ featureName(feature.property_feature_id) }}</span>
                    </div>
                </TableCell>
                <TableCell class="text-right">
                    {{ feature.quantity ?? '-' }}
                </TableCell>
                <TableCell class="text-right">
                    <Button
                        type="button"
                        variant="ghost"
                        size="icon"
                        @click="emit('edit', index)"
                    >
                        <Pencil class="size-4" />
                    </Button>
                    <Button
                        type="button"
                        variant="ghost"
                        size="icon"
                        @click="emit('remove', index)"
                    >
                        <Trash2 class="size-4 text-destructive" />
                    </Button>
                </TableCell>
            </TableRow>
        </TableBody>
    </Table>
</template>
