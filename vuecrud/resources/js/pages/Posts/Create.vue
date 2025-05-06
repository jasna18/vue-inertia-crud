<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head,Link,useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Button } from '@/components/ui/button';
import { BButton, BContainer } from 'bootstrap-vue-next';
import 'bootstrap/dist/css/bootstrap.css';
import 'bootstrap-vue-next/dist/bootstrap-vue-next.css';

// /posts/create' is  127.0.0.1:8000/posts/create
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Posts Create',
        href: '/posts/create',
    },
];
//useForm is provideed by inertiajs/vue3

const form = useForm({
    title: "",
    body: "",
});
//
function submit(){
    form.post(route('posts.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
        onError: () => {
            console.log(form.errors);
        },
    });
}

</script>
<template>
    <Head title="Posts Create" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="container py-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">Posts</h2>
                    <Link  class="btn btn-success btn-sm" href="/posts">
                        <i class="fas fa-plus me-1"></i> Back
                    </Link>
                </div>
                
                <div class="card-body">
                    <!-- <form @submit.prevent="form.post(route('posts.store'))" class="space-y-6"> -->
                     <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-2">
                        <Label for="title">Title:</Label>
                        <Input
                            id="title" name="title"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.title"
                            placeholder="your title"
                        />
                        <InputError class="mt-2" :message="form.errors.title" />
                    </div>
                    <div class="grid gap-2 mt-3">
                        <Label for="body">Body:</Label>
                        <textarea
                            id="body" name="body"
                            type="text"
                            class="mt-1 block w-full border border-input rounded-md h-15"
                            v-model="form.body"
                            placeholder="your contents"
                        ></textarea>
                        <InputError class="mt-2" :message="form.errors.body" />
                    </div>
                    <div class="flex items-center gap-4 mt-3">
                        <Button :disabled="form.processing">Submit</Button>          
                    </div>
                    </form>
            </div>
        </div>
        </div>
    </AppLayout>
</template>
