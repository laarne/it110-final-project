<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowUpRight } from '@lucide/vue';
import { profile, skillGroups } from '@/data/profile';
import { login } from '@/routes';
import { manage } from '@/routes/projects';
import type { Project } from '@/types/project';

// The latest saved projects, sent by ProjectController::index().
defineProps<{ projects: Project[] }>();

const sections = [
    { label: 'Projects', href: '#projects' },
    { label: 'Skills', href: '#skills' },
    { label: 'Contact', href: '#contact' },
];
</script>

<template>
    <Head :title="profile.name">
        <meta
            head-key="description"
            name="description"
            :content="profile.bio"
        />
    </Head>

    <div class="min-h-screen bg-background text-foreground">
        <div class="mx-auto max-w-5xl px-5 sm:px-8">
            <header
                class="flex flex-wrap items-center justify-between gap-x-8 gap-y-3 py-6"
            >
                <p class="font-semibold">{{ profile.name }}</p>
                <nav aria-label="Page sections" class="-mx-2 flex text-sm">
                    <a
                        v-for="section in sections"
                        :key="section.href"
                        :href="section.href"
                        class="rounded-md px-2 py-2 underline-offset-4 hover:underline"
                    >
                        {{ section.label }}
                    </a>
                </nav>
            </header>

            <main>
                <section
                    class="grid gap-10 py-12 sm:py-16 lg:grid-cols-[1fr_18rem] lg:items-center lg:gap-12 lg:py-24"
                >
                    <div>
                        <h1
                            class="max-w-3xl text-4xl leading-tight font-semibold tracking-tight text-balance sm:text-6xl"
                        >
                            {{ profile.name }}
                        </h1>
                        <p
                            class="mt-6 max-w-xl text-lg leading-relaxed text-muted-foreground"
                        >
                            {{ profile.bio }}
                        </p>
                    </div>
                    <img
                        :src="profile.photo"
                        :alt="`Portrait of ${profile.name}`"
                        width="640"
                        height="800"
                        class="h-auto w-48 rounded-xl sm:w-60 lg:w-full"
                    />
                </section>

                <section
                    id="projects"
                    aria-labelledby="projects-title"
                    class="scroll-mt-6 border-t py-12 sm:py-16"
                >
                    <h2 id="projects-title" class="text-2xl font-semibold">
                        Projects
                    </h2>

                    <p
                        v-if="projects.length === 0"
                        class="mt-6 text-muted-foreground"
                    >
                        No projects to show yet. Please check back soon.
                    </p>

                    <ul v-else class="mt-6 divide-y">
                        <li
                            v-for="project in projects"
                            :key="project.id"
                            class="grid gap-2 py-8 sm:grid-cols-[8rem_1fr] sm:gap-8"
                        >
                            <p
                                class="text-sm font-medium text-teal-700 sm:pt-1 dark:text-teal-300"
                            >
                                {{ project.category }}
                            </p>
                            <div class="min-w-0">
                                <h3 class="text-xl font-semibold break-words">
                                    {{ project.title }}
                                </h3>
                                <p
                                    class="mt-2 max-w-prose leading-relaxed break-words whitespace-pre-line text-muted-foreground"
                                >
                                    {{ project.description }}
                                </p>
                                <a
                                    v-if="project.project_url"
                                    :href="project.project_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    :aria-label="`View ${project.title} (opens in a new tab)`"
                                    class="mt-4 inline-flex items-center gap-1 font-medium underline underline-offset-4 hover:text-teal-700 dark:hover:text-teal-300"
                                >
                                    View project
                                    <ArrowUpRight
                                        class="size-4"
                                        aria-hidden="true"
                                    />
                                </a>
                            </div>
                        </li>
                    </ul>
                </section>

                <section
                    id="skills"
                    aria-labelledby="skills-title"
                    class="scroll-mt-6 border-t py-12 sm:py-16"
                >
                    <h2 id="skills-title" class="text-2xl font-semibold">
                        Skills
                    </h2>
                    <div class="mt-8 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                        <div v-for="group in skillGroups" :key="group.title">
                            <h3
                                class="text-sm font-medium text-teal-700 dark:text-teal-300"
                            >
                                {{ group.title }}
                            </h3>
                            <ul class="mt-3 space-y-2 text-lg">
                                <li v-for="skill in group.skills" :key="skill">
                                    {{ skill }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section
                    id="contact"
                    aria-labelledby="contact-title"
                    class="scroll-mt-6 border-t py-12 sm:py-16"
                >
                    <h2 id="contact-title" class="text-2xl font-semibold">
                        Contact
                    </h2>
                    <a
                        :href="`mailto:${profile.email}`"
                        class="mt-6 inline-block text-xl font-medium break-all underline underline-offset-4 hover:text-teal-700 sm:text-3xl dark:hover:text-teal-300"
                    >
                        {{ profile.email }}
                    </a>
                </section>
            </main>

            <footer
                class="flex flex-wrap justify-between gap-4 border-t py-6 text-sm text-muted-foreground"
            >
                <a
                    :href="profile.github"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="underline-offset-4 hover:underline"
                >
                    GitHub
                </a>
                <Link
                    v-if="$page.props.auth.user?.is_owner"
                    :href="manage()"
                    class="underline-offset-4 hover:underline"
                >
                    Manage projects
                </Link>
                <Link
                    v-else-if="!$page.props.auth.user"
                    :href="login()"
                    class="underline-offset-4 hover:underline"
                >
                    Owner sign in
                </Link>
            </footer>
        </div>
    </div>
</template>
