<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { useTemplateRef } from 'vue';
import ProjectList from '@/components/ProjectList.vue';
import { Button } from '@/components/ui/button';
import { useProjectEditor } from '@/composables/useProjectEditor';
import { manage } from '@/routes/projects';
import type { Project } from '@/types/project';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Manage Projects', href: manage() }],
    },
});

const props = defineProps<{
    projects: Project[];
    categories: string[];
}>();

const {
    projects,
    editingId,
    formKey,
    fields,
    errors,
    message,
    busy,
    edit,
    save,
    remove,
} = useProjectEditor(props.projects);

const editor = useTemplateRef<HTMLElement>('editor');

function startEditing(project: Project) {
    edit(project);
    // On long lists the form may be off screen, so bring it into view.
    editor.value?.scrollIntoView({ behavior: 'smooth' });
}
</script>

<template>
    <Head title="Manage Projects" />

    <div class="flex w-full max-w-4xl flex-col gap-8 p-4 sm:p-6">
        <h1 class="text-2xl font-semibold tracking-tight">Manage Projects</h1>

        <section ref="editor" class="scroll-mt-4">
            <h2 class="mb-4 font-semibold">
                {{ editingId === null ? 'Add a project' : 'Edit project' }}
            </h2>

            <!-- Field names must match the rules in ProjectRequest.php. -->
            <FormKit
                :key="formKey"
                type="form"
                :value="fields"
                :input-errors="errors"
                :errors="message ? [message] : []"
                :disabled="busy"
                :submit-label="
                    editingId === null ? 'Add project' : 'Save changes'
                "
                @submit="save"
            >
                <FormKit
                    type="text"
                    name="title"
                    label="Title"
                    validation="required|length:1,120"
                    maxlength="120"
                />
                <FormKit
                    type="textarea"
                    name="description"
                    label="Description"
                    rows="4"
                    validation="required|length:1,2000"
                    maxlength="2000"
                />
                <FormKit
                    type="select"
                    name="category"
                    label="Category"
                    placeholder="Choose a category"
                    :options="categories"
                    validation="required"
                />
                <FormKit
                    type="url"
                    name="project_url"
                    label="Project link"
                    help="Optional. Start with https://"
                    validation="url"
                    maxlength="255"
                />
            </FormKit>

            <Button
                v-if="editingId !== null"
                type="button"
                variant="outline"
                :disabled="busy"
                @click="edit()"
            >
                Cancel edit
            </Button>
        </section>

        <section>
            <h2 class="mb-4 font-semibold">Saved projects</h2>

            <ProjectList
                v-if="projects.length"
                :projects="projects"
                :busy="busy"
                @edit="startEditing"
                @remove="remove"
            />
            <p v-else class="text-muted-foreground">No projects yet.</p>
        </section>
    </div>
</template>
