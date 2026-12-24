<script setup lang="ts">
import { Button } from '@/components/ui/button';
import type { Project } from '@/types/project';

defineProps<{
    projects: Project[];
    busy: boolean;
}>();

// The page decides what Edit and Delete do.
defineEmits<{
    edit: [project: Project];
    remove: [project: Project];
}>();
</script>

<template>
    <ul class="divide-y rounded-lg border">
        <li
            v-for="project in projects"
            :key="project.id"
            class="flex flex-col gap-3 p-4 sm:flex-row sm:items-start sm:justify-between"
        >
            <div class="min-w-0">
                <p class="font-medium break-words">{{ project.title }}</p>
                <p class="text-sm text-muted-foreground">
                    {{ project.category }}
                </p>
                <p class="mt-1 text-sm break-words whitespace-pre-line">
                    {{ project.description }}
                </p>
                <a
                    v-if="project.project_url"
                    :href="project.project_url"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-1 inline-block text-sm break-all underline"
                >
                    {{ project.project_url }}
                </a>
            </div>

            <div class="flex shrink-0 gap-2">
                <Button
                    type="button"
                    variant="outline"
                    size="sm"
                    :disabled="busy"
                    :aria-label="`Edit ${project.title}`"
                    @click="$emit('edit', project)"
                >
                    Edit
                </Button>
                <Button
                    type="button"
                    variant="destructive"
                    size="sm"
                    :disabled="busy"
                    :aria-label="`Delete ${project.title}`"
                    @click="$emit('remove', project)"
                >
                    Delete
                </Button>
            </div>
        </li>
    </ul>
</template>
