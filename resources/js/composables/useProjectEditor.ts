import { ref } from 'vue';
import { requestFailure } from '@/services/http';
import { deleteProject, saveProject } from '@/services/projects';
import type { ProjectFields } from '@/services/projects';
import type { Project } from '@/types/project';

function toFields(project: Project | null): ProjectFields {
    return {
        title: project?.title ?? '',
        description: project?.description ?? '',
        category: project?.category ?? '',
        project_url: project?.project_url ?? '',
    };
}

// Holds the project list and the form state for the Manage Projects page.
export function useProjectEditor(initialProjects: Project[]) {
    const projects = ref<Project[]>([...initialProjects]);
    const editingId = ref<number | null>(null);
    const formKey = ref(0);
    const fields = ref<ProjectFields>(toFields(null));
    const errors = ref<Record<string, string[]>>({});
    const message = ref('');
    const busy = ref(false);

    function clearErrors() {
        errors.value = {};
        message.value = '';
    }

    // With a project: fill the form to edit it. Without one: blank Add form.
    function edit(project: Project | null = null) {
        editingId.value = project?.id ?? null;
        fields.value = toFields(project);
        clearErrors();
        // Changing the key makes Vue rebuild the form with the new values.
        formKey.value += 1;
    }

    // Run one request at a time and show any error it returns.
    async function run(action: () => Promise<void>) {
        if (busy.value) {
            return;
        }

        busy.value = true;
        clearErrors();

        try {
            await action();
        } catch (error) {
            const failure = requestFailure(error);
            errors.value = failure.fields;
            message.value = failure.message;
        } finally {
            busy.value = false;
        }
    }

    function save(values: ProjectFields) {
        return run(async () => {
            // Wait for Laravel to save before changing the visible list.
            const saved = await saveProject(values, editingId.value);

            projects.value = [
                saved,
                ...projects.value.filter((project) => project.id !== saved.id),
            ].sort((a, b) => b.id - a.id);

            edit();
        });
    }

    function remove(project: Project) {
        if (!window.confirm(`Delete "${project.title}"?`)) {
            return;
        }

        return run(async () => {
            await deleteProject(project.id);

            projects.value = projects.value.filter(
                (item) => item.id !== project.id,
            );

            // Clear the form if it was editing the deleted project.
            if (editingId.value === project.id) {
                edit();
            }
        });
    }

    return {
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
    };
}
